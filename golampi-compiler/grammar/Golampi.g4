grammar Golampi;

start   : decl+ EOF
        ;


decl            : 'var' ID (',' ID)* type ('=' expr (',' expr)*)?               # VarDcl
                | 'const' ID type '=' expr                                      # ConstDcl
                | 'func' ID '(' paramList? ')' returnTypeList? '{' inst* '}'    # FuncDcl
                | ID (',' ID)* ':=' expr (',' expr)*                            # ShortVarDcl
                ;

inst            : decl 
                | stmt
                ;

paramList       : param (',' param)*
                ;

param           : ID type                                               # ValueParam
                | ID '*' type                                           # RefParam
                ;

returnTypeList  : type                                                  # SingleReturn
                | '(' type (',' type)* ')'                              # MultipleReturn
                ;

stmt            : 'fmt' '.' 'Println' '(' argList ')'                   # PrintlnStmt
                | expr                                                  # ExprStmt
                | '{' inst* '}'                                         # BlockStmt
                | 'if' expr stmt ('else' stmt)?                         # IfStmt
                | 'switch' expr '{' case* 'default' ':' inst* '}'       # SwitchStmt
                | 'for' (forInit) ';' expr ';' expr  '{' inst* '}'      # ForStmt
                | 'for' expr '{' inst* '}'                              # WhileStmt
                | 'for' '{' inst* '}'                                   # InfiniteForStmt
                | 'for' ID 'in' expr '..' expr '{' inst* '}'            # RangeForStmt
                | 'continue'    					# ContinueStmt
                | 'break'    						# BreakStmt
                | 'return' expList?    		                        # ReturnStmt
                ;

forInit : decl | expr
        ;

case    : 'case' expr (',' expr)* ':' inst*
        ;

expr    : '-' expr                              # Negate
        | '!' expr                              # Not
    	| expr call+			        # Callee
        | expr op=('*'|'/'|'%') expr            # MulDivMod
        | expr op=('+'|'-') expr                # AddSub
        | expr op=('<'|'>'|'<='|'>=') expr      # Relational
        | expr op=('=='|'!=') expr              # Equality
        | expr op='&&' expr                     # And
        | expr op='||' expr                     # Or
        | <assoc=right> expr asgnOp expr        # Assign
        | expr '++'                             # PostInc
        | expr '--'                             # PostDec
        | '(' expr ')'                          # Parens
        | INT                                   # Int
        | FLOAT                                 # Float
        | BOOL                                  # Bool
        | STRING                                # String
        | RUNE                                  # Rune
        | NIL                                   # Nil
        | ID                                    # Id
        | arrayExp                              # ArrayExpr
        ;

arrayExp : type array                           # ArrayLiteralExpr
         ;

array   : '{' (expList | arrayList) ','? '}'    # ArrayLiteral
        ;

call    : '(' argList? ')'	                # FuncCall
        | '[' expr ']'	                        # ArrayAccess
        ;

argList : arg (',' arg)*
        ;

arg     : '&' expr                              # RefArg
        | expr                                  # ValArg
        ;

expList : expr (',' expr)*
        ;

arrayList : array (',' array)*
          ;

asgnOp  : '='
        | '+='
        | '-='
        | '*='
        | '/='
        ;

primitive : 'int'
          | 'float'
          | 'bool'
          | 'rune'
          | 'string'  
          ;

BOOL    : 'true' | 'false'
        ;

NIL     : 'nil'
        ;

type    : primitive                             # PrimitiveType
        | ('[' expr ']')+ primitive             # ArrayTypeAlt
        ;


ID      : [a-zA-Z_][a-zA-Z0-9_]*
        ;

INT     : [0-9]+
        ;

FLOAT   : [0-9]+ '.' [0-9]+
        ;

STRING  : '"' ( '\\' . | ~["\\] )* '"'
        ;

RUNE    : '\'' ( '\\' . | ~['\\] ) '\''
        ;

WS      : [ \t\r\n]+ -> skip
        ;

LINE_COMMENT    : '//' ~[\r\n]* -> channel(HIDDEN)
                ;

BLOCK_COMMENT   : '/*' .*? '*/' -> channel(HIDDEN)
                ;