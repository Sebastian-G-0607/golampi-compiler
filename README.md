# Golampi Interpreter: Especificacion Tecnica

## 1. Arquitectura del Compilador/Interprete

### 1.1 Frontend
- Generador: ANTLR 4.13.2.
- Archivo fuente de gramatica: `golampi-interpreter/grammar/Golampi.g4`.
- Artefactos generados en PHP:
	- `GolampiLexer`.
	- `GolampiParser`.
	- `GolampiVisitor`.
	- `GolampiBaseVisitor`.
	- Contextos de parseo (`StartContext`, `DeclContext`, `StmtContext`, `ExprContext`, etc.) en `GolampiParser.php`.

### 1.2 Backend Runtime (PHP 8.4)
- Patrón de ejecucion: Visitor sobre Parse Tree ANTLR.
- Pipeline semantico en dos pasadas:
	- `DeclarationVisitor`: registro de simbolos, funciones y validaciones de declaracion.
	- `InterpreterVisitor`: ejecucion de instrucciones y expresiones.
- Entorno de ejecucion:
	- `Environment`: tabla jerarquica de variables por ambito.
	- `SymbolTable`: reporte estructurado de simbolos.
	- `ErrorsTable`: agregacion tipada de errores lexicos/sintacticos/semanticos/fatales.

### 1.3 Orquestacion del servicio
- Punto de entrada HTTP: `golampi-interpreter/public/index.php` (Slim 4).
- Endpoint principal: `POST /api/parse`.
- Controlador: `ParserController::parse()`.
- Servicio central: `InterpreterService::interpret(string $code): array`.

---

## 2. Gramática Formal de Golampi

### 2.1 Tipos de datos soportados
- Primitivos: `int`, `float`, `bool`, `rune`, `string`, `nil`.
- Arreglos tipados y multidimensionales con tamano declarado:
	- Forma de tipo: `([expr])+ primitive`.
	- Ejemplo sintactico: `[3]int`, `[2][4]float`.

### 2.2 Estructuras de control soportadas
- Condicional: `if (...) ... else ...`.
- Seleccion multiple: `switch expr { case ... default: ... }`.
- Iteracion:
	- `for init; cond; post { ... }`.
	- `for cond { ... }`.
	- `for { ... }`.
- Transferencia de control: `break`, `continue`, `return`.

### 2.3 Producciones principales

```ebnf
start           ::= decl+ EOF ;

decl            ::= "var" ID ("," ID)* type ("=" expr ("," expr)*)?
					| "const" ID type "=" expr
					| "func" ID "(" paramList? ")" returnTypeList? "{" inst* "}"
					| ID ("," ID)* ":=" expr ("," expr)* ;

inst            ::= decl | stmt ;

paramList       ::= param ("," param)* ;
param           ::= ID type | ID "*" type ;

returnTypeList  ::= type | "(" type ("," type)* ")" ;

stmt            ::= expr
					| "{" inst* "}"
					| "if" expr stmt ("else" stmt)?
					| "switch" expr "{" case* "default" ":" inst* "}"
					| "for" forInit ";" expr ";" expr "{" inst* "}"
					| "for" expr "{" inst* "}"
					| "for" "{" inst* "}"
					| "continue"
					| "break"
					| "return" expList? ;

forInit         ::= decl | expr ;
case            ::= "case" expr ("," expr)* ":" inst* ;

expr            ::= "-" expr
                    | "!" expr
					| expr call+
					| expr ("*"|"/"|"%") expr
					| expr ("+"|"-") expr
					| expr ("<"|">"|"<="|">=") expr
					| expr ("=="|"!=") expr
					| expr "&&" expr
					| expr "||" expr
					| expr asgnOp expr
					| expr "++"
					| expr "--"
					| "(" expr ")"
					| INT | FLOAT | BOOL | STRING | RUNE | NIL | ID
					| arrayExp ;

arrayExp        ::= type array ;
array           ::= "{" (expList | arrayList) ","? "}" ;
call            ::= "(" argList? ")" | "[" expr "]" ;
argList         ::= arg ("," arg)* ;
arg             ::= "&" expr | expr ;
expList         ::= expr ("," expr)* ;
arrayList       ::= array ("," array)* ;

asgnOp          ::= "=" | "+=" | "-=" | "*=" | "/=" ;

primitive       ::= "int" | "float" | "bool" | "rune" | "string" ;
type            ::= primitive | ("[" expr "]")+ primitive ;
```

### 2.4 Observaciones semanticas implementadas
- Declaraciones variables:
	- Verificacion de compatibilidad de tipo declarado vs valor inicial.
	- Inicializacion por defecto para variables sin expresion.
- Constantes:
	- Inicializacion obligatoria.
	- Encapsulado mediante wrappers inmutables (`*ConstValue`).
- Funciones:
	- Registro en pasada de declaraciones.
	- Invocacion con validacion de aridad, tipos y paso por referencia (`&`).
- Arreglos:
	- Validacion de dimensiones y cardinalidad en literales multidimensionales.
- Flujo:
	- `break`, `continue`, `return` propagados via excepciones de control.

---

## 3. Modelo de Tipos y Runtime

### 3.1 Jerarquia de valores
- Base: `ValueWrapper`.
- Escalares: `IntValue`, `FloatValue`, `StringValue`, `BoolValue`, `RuneValue`, `NilValue`, `VoidValue`.
- Compuestos:
	- `ArrayValue` (contiene `Instance` + metadato de tipo completo).
	- `FunctionValue` (contiene `Invocable`).
	- `MultipleReturnValue`.
	- `InstanceValue`.

### 3.2 Funciones embebidas
- Registradas por `Embeded::Generate(Environment)`:
	- `fmtPrintln`.
	- `len`.
	- `now`.
	- `substr`.
	- `typeOf`.

### 3.3 Manejo de errores
- Lexico: `LexicalErrorListener`.
- Sintactico: `SyntaxErrorListener`.
- Semantico/fatal: `ErrorsTable` + `InterpreterError` (`ErrorType`).
- Reportes HTML:
	- `golampi-interpreter/outputs/errors.html`.
	- `golampi-interpreter/outputs/symbols.html`.

---

## 4. Diagrama de Clases

```mermaid
classDiagram
		class GolampiLexer
		class GolampiParser
		class GolampiVisitor {
				<<interface>>
		}
		class GolampiBaseVisitor
		class StartContext
		class DeclContext
		class StmtContext
		class ExprContext
		class FuncDclContext

		class InterpreterService
		class ParserController
		class DeclarationVisitor
		class InterpreterVisitor
		class ExpresionesHandler {
				<<trait>>
		}
		class TypeHelpers {
				<<trait>>
		}

		class Environment
		class SymbolTable
		class ErrorsTable
		class InterpreterError
		class ErrorType {
				<<enum>>
		}

		class Invocable {
				<<interface>>
		}
		class ForeignFunction
		class LanguageClass
		class LanguageArray
		class Instance

		class ValueWrapper
		class FunctionValue
		class ArrayValue
		class MultipleReturnValue
		class IntValue
		class FloatValue
		class StringValue
		class BoolValue
		class RuneValue
		class NilValue
		class VoidValue

		class Embeded
		class FmtPrint
		class Len
		class Now
		class Substr
		class TypeOf

		class BreakException
		class ContinueException
		class ReturnException

		GolampiBaseVisitor ..|> GolampiVisitor
		DeclarationVisitor --|> GolampiBaseVisitor
		InterpreterVisitor --|> GolampiBaseVisitor
		DeclarationVisitor ..> ExpresionesHandler
		DeclarationVisitor ..> TypeHelpers
		InterpreterVisitor ..> ExpresionesHandler
		InterpreterVisitor ..> TypeHelpers

		GolampiParser --> StartContext : start()
		GolampiParser --> DeclContext
		GolampiParser --> StmtContext
		GolampiParser --> ExprContext
		GolampiParser --> FuncDclContext

		ParserController --> InterpreterService
		InterpreterService --> GolampiLexer
		InterpreterService --> GolampiParser
		InterpreterService --> DeclarationVisitor
		InterpreterService --> InterpreterVisitor
		InterpreterService --> ErrorsTable
		InterpreterService --> SymbolTable

		DeclarationVisitor --> Environment
		DeclarationVisitor --> ErrorsTable
		DeclarationVisitor --> SymbolTable
		InterpreterVisitor --> Environment
		InterpreterVisitor --> ErrorsTable

		Invocable <|.. ForeignFunction
		Invocable <|.. LanguageClass
		Invocable <|.. LanguageArray
		Invocable <|.. FmtPrint
		Invocable <|.. Len
		Invocable <|.. Now
		Invocable <|.. Substr
		Invocable <|.. TypeOf

		ValueWrapper <|-- IntValue
		ValueWrapper <|-- FloatValue
		ValueWrapper <|-- StringValue
		ValueWrapper <|-- BoolValue
		ValueWrapper <|-- RuneValue
		ValueWrapper <|-- NilValue
		ValueWrapper <|-- VoidValue
		ValueWrapper <|-- FunctionValue
		ValueWrapper <|-- ArrayValue
		ValueWrapper <|-- MultipleReturnValue
		ValueWrapper <|-- Instance

		FunctionValue --> Invocable
		ArrayValue --> Instance
		LanguageArray --> LanguageClass
		Embeded --> FmtPrint
		Embeded --> Len
		Embeded --> Now
		Embeded --> Substr
		Embeded --> TypeOf

		ReturnException --|> Exception
		BreakException --|> Exception
		ContinueException --|> Exception
```

---

## 5. Diagrama de Flujo del Ciclo de Procesamiento

```mermaid
flowchart TD
    A["Codigo fuente Golampi"] --> B["InterpreterService.interpret()"];
    B --> C["Normalizacion de llamadas de paquete"];
    C --> D["InputStream"];
    D --> E["GolampiLexer"];
    E --> F["CommonTokenStream"];
    F --> G["GolampiParser"];
    G --> H["Parse Tree: start()"];

    E --> I{"Errores lexicos"};
    G --> J{"Errores sintacticos"};
    I -->|"Si"| K["Registrar en ErrorsTable"];
    J -->|"Si"| K;
    K --> L["Generar reportes HTML: errors y symbols"];
    L --> M["Retornar salida con errores"];

    I -->|"No"| N["Primera pasada: DeclarationVisitor"];
    J -->|"No"| N;
    N --> O{"Errores semanticos tempranos"};
    O -->|"Si"| L;

    O -->|"No"| P["Extraer entorno global y mapa de funciones"];
    P --> Q["Segunda pasada: InterpreterVisitor"];
    Q --> R["Embeded.Generate registra funciones nativas"];
    R --> S["executeMain()"];
    S --> T["Ejecucion de instrucciones y expresiones"];
    T --> U["Control de flujo por excepciones"];
    U --> V["Acumular output, simbolos y errores"];
    V --> L;
    L --> W["Respuesta JSON: output, errors, environment"];
```

---

## 6. Reglas Operacionales Relevantes

### 6.1 Resolucion de ambitos
- `Environment` implementa busqueda recursiva al padre para lectura/asignacion.
- Cada bloque/loop crea un entorno hijo con nombre de scope incremental (`nextScopeName`).

### 6.2 Asignacion y mutabilidad
- Variables: mutables mediante operadores `=`, `+=`, `-=`, `*=`, `/=` y postfix `++`, `--`.
- Constantes: protegidas por wrappers `ConstWrapper`.

### 6.3 Llamadas e invocabilidad
- Toda llamada se resuelve a `FunctionValue -> Invocable`.
- Funciones de usuario encapsuladas en `ForeignFunction` con cierre (`closure`) sobre `Environment`.

### 6.4 Arreglos
- Representacion runtime mediante `ArrayValue(Instance, type)`.
- Acceso indexado por cadena de indice en `Instance::Get/Set`.
- Validaciones activas:
	- tipo de indice entero,
	- limites,
	- consistencia dimensional,
	- cardinalidad exacta del literal.

### 6.5 Reportabilidad
- Tabla de errores serializable (`toArray`) y exportable a HTML.
- Tabla de simbolos con tipo inferido, scope, valor, linea y columna.
