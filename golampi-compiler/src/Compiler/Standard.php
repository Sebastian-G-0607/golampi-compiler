<?php


class StandardLibrary
{
    private array $usedFunctions = [];
    private array $usedSymbols = [];

    public function use(string $function): void
    {
        if (!in_array($function, $this->usedFunctions)) {
            $this->usedFunctions[] = $function;
        }

        if ($function === 'print_integer') {
            if (!in_array('minus_sign', $this->usedSymbols)) {
                $this->usedSymbols[] = 'minus_sign';
            }
        } elseif ($function === 'print_float') {
            if (!in_array('dot_char', $this->usedSymbols)) {
                $this->usedSymbols[] = 'dot_char';
            }
            if (!in_array('zero_char', $this->usedSymbols)) {
                $this->usedSymbols[] = 'zero_char';
            }
        } elseif ($function === 'print_bool') {
            if (!in_array('true_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'true_str';
            }
            if (!in_array('false_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'false_str';
            }
        } elseif ($function === 'now') {
            if (!in_array('dash_char', $this->usedSymbols)) {
                $this->usedSymbols[] = 'dash_char';
            }
            if (!in_array('colon_char', $this->usedSymbols)) {
                $this->usedSymbols[] = 'colon_char';
            }
            if (!in_array('space_char', $this->usedSymbols)) {
                $this->usedSymbols[] = 'space_char';
            }
            if (!in_array('days_in_month', $this->usedSymbols)) {
                $this->usedSymbols[] = 'days_in_month';
            }
        } elseif ($function === 'typeOf') {
            if (!in_array('type_Int_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'type_Int_str';
            }
            if (!in_array('type_Float_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'type_Float_str';
            }
            if (!in_array('type_String_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'type_String_str';
            }
            if (!in_array('type_Bool_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'type_Bool_str';
            }
            if (!in_array('type_Rune_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'type_Rune_str';
            }
            if (!in_array('type_Array_str', $this->usedSymbols)) {
                $this->usedSymbols[] = 'type_Array_str';
            }
        }
    }

    public function getFunctionDefinitions(): string
    {
        $functions = [];

        foreach ($this->usedFunctions as $function) {
            if (isset(self::FUNCTION_DEFINITIONS[$function])) {
                $functions[] = self::FUNCTION_DEFINITIONS[$function];
            }
        }

        $fnDefs = implode("\n", $functions);

        $symbols = [];
        foreach ($this->usedSymbols as $symbol) {
            if (isset(self::SYMBOLS[$symbol])) {
                $symbols[] = self::SYMBOLS[$symbol];
            }
        }
        $symbolsDefs = implode("\n", $symbols);

        return $fnDefs . "\n" . $symbolsDefs;
    }

    private const FUNCTION_DEFINITIONS = [
        'print_integer' => '
print_integer:
    stp x29, x30, [sp, #-16]!
    stp x19, x20, [sp, #-16]!
    stp x21, x22, [sp, #-16]!
    stp x23, x24, [sp, #-16]!
    stp x25, x26, [sp, #-16]!
    stp x27, x28, [sp, #-16]!

    mov x19, x0
    cmp x19, #0
    bge positive_number

    mov x0, #1
    adr x1, minus_sign
    mov x2, #1
    mov w8, #64
    svc #0

    neg x19, x19

positive_number:
    sub sp, sp, #32
    mov x22, sp

    mov x23, #0

    cmp x19, #0
    bne convert_loop

    mov w24, #48
    strb w24, [x22, x23]
    add x23, x23, #1
    b print_result

convert_loop:
    mov x24, #10
    udiv x25, x19, x24
    msub x26, x25, x24, x19

    add x26, x26, #48
    strb w26, [x22, x23]
    add x23, x23, #1

    mov x19, x25
    cbnz x19, convert_loop

    mov x27, #0
reverse_loop:
    sub x28, x23, x27
    sub x28, x28, #1

    cmp x27, x28
    bge print_result

    ldrb w24, [x22, x27]
    ldrb w25, [x22, x28]
    strb w25, [x22, x27]
    strb w24, [x22, x28]

    add x27, x27, #1
    b reverse_loop

print_result:
    mov x0, #1
    mov x1, x22
    mov x2, x23
    mov w8, #64
    svc #0

    add sp, sp, #32
    ldp x27, x28, [sp], #16
    ldp x25, x26, [sp], #16
    ldp x23, x24, [sp], #16
    ldp x21, x22, [sp], #16
    ldp x19, x20, [sp], #16
    ldp x29, x30, [sp], #16
    ret
    ',

        'print_string' => '
print_string:
    stp     x29, x30, [sp, #-16]!
    stp     x19, x20, [sp, #-16]!

    mov     x19, x0

print_loop:
    ldrb    w20, [x19]

    cbz     w20, print_done

    mov     x0, #1
    mov     x1, x19
    mov     x2, #1
    mov     x8, #64
    svc     #0

    add     x19, x19, #1

    b       print_loop

print_done:
    ldp     x19, x20, [sp], #16
    ldp     x29, x30, [sp], #16
    ret
    ',
        'concat_string' => '
concat_string:
    stp x29, x30, [sp, #-16]!
    stp x19, x20, [sp, #-16]!
    stp x21, x22, [sp, #-16]!
    stp x23, x24, [sp, #-16]!
    stp x25, x26, [sp, #-16]!
    stp x27, x28, [sp, #-16]!

    mov x19, x0                 // cargar dirección de la primera cadena en x19

traverse_first:
    ldrb w20, [x19]             // cargar el byte actual

    cbz w20, load_second        // si el byte es 0 (fin de cadena), guardar la segunda cadena
                                // cbz revisa si w20 es cero

    strb w20, [x10]             // almacenar el byte en la posición actual del heap
    mov x0, #1
    add x10, x10, x0

    add x19, x19, #1

    b traverse_first

load_second:
    mov x19, x1                 // cargar dirección de la segunda cadena en x19

traverse_second:
    ldrb w20, [x19]
    cbz w20, traverse_done      // si el byte es 0 (fin de cadena), salir del bucle

    strb w20, [x10]             // almacenar el byte en la posición actual del heap
    mov x0, #1
    add x10, x10, x0

    add x19, x19, #1

    b traverse_second

traverse_done:
    mov w20, #0
    strb w20, [x10]         // agregar el byte nulo al final de la cadena concatenada
    mov x0, #1
    add x10, x10, x0

    ldp x27, x28, [sp], #16
    ldp x25, x26, [sp], #16
    ldp x23, x24, [sp], #16
    ldp x21, x22, [sp], #16
    ldp x19, x20, [sp], #16
    ldp x29, x30, [sp], #16
    ret
    '
    ,
        'repeat_string' => '
repeat_string:
    // guardar registros para no afectar el resto del programa
    // los registros que realmente vamos a utilizar (x19 al x22, x29 y x30).
    stp x29, x30, [sp, #-16]!
    stp x19, x20, [sp, #-16]!
    stp x21, x22, [sp, #-16]!

    // Comparamos x0 con 4096 para saber si es el entero o el puntero.
    cmp x0, #4096               
    b.lo x0_is_int              // si x0 es menor a 4096, saltamos porque x0 es el entero "n"

x0_is_pointer:
    mov x19, x0                 // x19 guardará la dirección base de la cadena
    mov x21, x1                 // x21 guardará el número de repeticiones "n"
    b setup_loop                // Saltamos a la preparación del bucle

x0_is_int:
    mov x19, x1                 // x19 guardará la dirección base de la cadena
    mov x21, x0                 // x21 guardará el número de repeticiones "n"

setup_loop:
    cbz x21, finish_repeat      // Si "n" es 0, no hay nada que copiar, saltamos al final

outer_loop:
    mov x22, x19                // x22 será el puntero de lectura. Lo reiniciamos al
                                // inicio de la cadena original en cada repetición.

// bucle interno
inner_loop:
    ldrb w20, [x22]             // Cargar el byte actual de la cadena en w20
    cbz w20, end_inner_loop     // Si es 0 (fin de cadena), terminamos de copiar esta vez

    strb w20, [x10]             // Almacenamos el byte en el heap
    add x10, x10, #1            // Avanzamos el puntero del heap 1 posición directamente
                                // (Esto es más eficiente que hacer mov x0, #1 y luego add)
    
    add x22, x22, #1            // Avanzamos al siguiente byte de la cadena original
    b inner_loop                // Repetimos para el siguiente carácter

end_inner_loop:
    sub x21, x21, #1            // Le restamos 1 a "n"
    cbnz x21, outer_loop        // Si "n" No es Cero, 
                                // volvemos arriba a iniciar otra copia de la cadena

finish_repeat:
    // cerrar la cadena concatenada con un byte nulo
    mov w20, #0
    strb w20, [x10]             // agregamos el byte nulo en el heap
    add x10, x10, #1            // avanzar el heap

    // restaurar los registros en orden inverso
    ldp x21, x22, [sp], #16
    ldp x19, x20, [sp], #16
    ldp x29, x30, [sp], #16
    ret
    '
    ,

        'print_float' => '
print_float:
    // preservamos registros de frame
    stp x29, x30, [sp, #-16]!   // frame pointer + link register
    mov x29, sp
    stp x19, x20, [sp, #-16]!   // x19 = bits del float / parte entera
    stp x21, x22, [sp, #-16]!   // x21 = divisor para ceros iniciales
    stp x23, x24, [sp, #-16]!   // x23 = base 10 / x24 = cociente temporal

    // fcvt convierte float32 a float64
    fcvt d0, s0

    // detectar signo negativo
    // fmov copia los bits de D0 a X19 para poder hacer test bit a bit.
    fmov x19, d0
    // El bit 63 es el bit de signo
    tst x19, #(1 << 63)         // revisa si el bit de signo es 1 (negativo)
    beq .Lskip_minus_f          // si el bit es 0, el número es positivo

    // imprimimos el carácter "-" vía syscall write
    mov x0, #1
    adr x1, minus_sign
    mov x2, #1
    mov x8, #64
    svc #0

    // negamos D0 para trabajar siempre con valor absoluto
    fneg d0, d0

.Lskip_minus_f:
    // imprimir la parte entera
    // fcvtzs trunca hacia cero y convierte a entero, no aproxima. ej 3.9 → 3
    fcvtzs x0, d0
    bl print_integer            // print_integer recibe el valor en X0

    // imprimir el punto decimal
    mov x0, #1
    adr x1, dot_char
    mov x2, #1 
    mov x8, #64
    svc #0

    // extraer la parte decimal
    // frintm redondea hacia abajo, equivalente a floor(), guardando la parte entera en D4.
    frintm d4, d0

    // Restamos la parte entera para quedarnos sólo con la parte decimal
    fsub d2, d0, d4             // se usan instrucciones con f en el nombre para indicar que operan con punto flotante
                                // d2 = número original - parte entera → d2 = 3.75 - 3.0 = 0.75

    // escalar la parte decimal * 1,000,000 para obtener 6 dígitos decimales
    // Cargamos 1000000.0 en D3
    // 1000000.0 = 0x412E848000000000
    //   bits[63:48] = 0x412E
    //   bits[47:32] = 0x8480
    //   bits[31:16] = 0x0000
    //   bits[15: 0] = 0x0000
    movz x1, #0x412E, lsl #48   // inserta los 16 bits más significativos
    movk x1, #0x8480, lsl #32   // inserta los siguientes 16 bits

    // los 32 bits bajos quedan en 0 automáticamente por MOVZ
    fmov d3, x1                 // copia bit-a-bit a D3 → d3 = 1000000.0

    // Multiplicamos: d2 = fracción * 1,000,000  →  p. ej. 0.75 → 750000.0
    fmul d2, d2, d3

    // Redondeamos al entero más cercano para evitar artefactos de punto flotante
    frintn d2, d2       // equivale a round() → 749999.6 → 750000.0; 0.000001 → 0.0

    // Convertimos a entero para poder imprimirlo con print_integer
    fcvtzs x0, d2
    mov x20, x0                 // x20 = parte decimal como entero (ej. 750000)

    // determinar cuántos ceros iniciales hay que imprimir
    // Empezamos con divisor = 100000 (10^5); si x20 < divisor → hay un cero al frente.
    // 100000 cabe en 17 bits, no necesita MOVK.
    movz x21, #0x0001, lsl #16
    movk x21, #0x86A0           // x21 = 100000
    mov x22, #0                 // contador de ceros impresos
    mov x23, #10                // constante para dividir el divisor

.Lleading_zero_loop_f:
    // dividimos x20 entre el divisor actual.
    // si el cociente es ≠ 0, el dígito más significativo ya no es cero.
    udiv x24, x20, x21
    cbnz x24, .Ldone_leading_f  // cociente ≠ 0 entonces salimos del bucle
                                // cbnz revisa si x24 es distinto de cero

    // imprimimos un 0 por cada dígito inicial nulo
    mov x0, #1
    adr x1, zero_char
    mov x2, #1
    mov x8, #64
    svc #0

    // reducimos el divisor en un orden de magnitud (÷10) y contamos
    udiv x21, x21, x23
    add x22, x22, #1

    // si el divisor llegó a 0 significa que x20 == 0: todos decimales son 0
    cbz x21, .Lexit_float
    b .Lleading_zero_loop_f

.Ldone_leading_f:
    // ya no hay ceros iniciales, imprimimos los dígitos restantes con print_integer
    mov x0, x20
    bl print_integer
    b .Lexit_float

.Lexit_float:
    // restauramos registros en orden inverso al prólogo
    ldp x23, x24, [sp], #16
    ldp x21, x22, [sp], #16
    ldp x19, x20, [sp], #16
    ldp x29, x30, [sp], #16
    ret
    ',
        'print_bool' => '
print_bool:
    stp x29, x30, [sp, #-16]!
    stp x19, x20, [sp, #-16]!
    stp x21, x22, [sp, #-16]!
    stp x23, x24, [sp, #-16]!
    stp x25, x26, [sp, #-16]!
    stp x27, x28, [sp, #-16]!

    mov x19, x0
    cmp x19, #0
    beq print_false

    b print_true
    
print_true:
    mov x0, #1
    adr x1, true_str
    mov x2, #4
    mov w8, #64
    svc #0
    
    b exit_bool
    
print_false:
    mov x0, #1
    adr x1, false_str
    mov x2, #5
    mov w8, #64
    svc #0

exit_bool:
    ldp x27, x28, [sp], #16
    ldp x25, x26, [sp], #16
    ldp x23, x24, [sp], #16
    ldp x21, x22, [sp], #16
    ldp x19, x20, [sp], #16
    ldp x29, x30, [sp], #16
    ret
    ',
    'string_len' => '
string_len:
    // x0 = puntero al string
    mov x1, #0              // contador de longitud
.Llen_loop:
    ldrb w2, [x0, x1]       // cargar byte del string
    cbz w2, .Llen_done      // si es 0 (null), terminar
    add x1, x1, #1
    b .Llen_loop
.Llen_done:
    mov x0, x1              // retornar longitud en x0
    ret
    ',

        'substr' => '
substr:
    // x0 = string address, x1 = start index, x2 = length
    stp x29, x30, [sp, #-16]!
    stp x19, x20, [sp, #-16]!

    mov x19, x10            // x19 = dirección base del nuevo string en el heap
    add x0, x0, x1          // avanzar puntero fuente hasta el start_index

.Lsubstr_loop:
    cbz x2, .Lsubstr_done   // Si length == 0, terminamos
    ldrb w20, [x0]          // Leer caracter original
    cbz w20, .Lsubstr_done  // Prevención: Si el string original terminó antes, salir

    strb w20, [x10]         // Guardar en el heap
    add x10, x10, #1        // Avanzar puntero del heap
    add x0, x0, #1          // Avanzar puntero fuente
    sub x2, x2, #1          // length--
    b .Lsubstr_loop

.Lsubstr_done:
    mov w20, #0             // Null-terminator
    strb w20, [x10]
    add x10, x10, #1        // Consolidar espacio en heap

    mov x0, x19             // Retornar la base del nuevo string
    
    ldp x19, x20, [sp], #16
    ldp x29, x30, [sp], #16
    ret
    ',

        'now' => '
now:
    stp x29, x30, [sp, #-16]!
    stp x19, x20, [sp, #-16]!
    stp x21, x22, [sp, #-16]!
    stp x23, x24, [sp, #-16]!
    stp x25, x26, [sp, #-16]!
    stp x27, x28, [sp, #-16]!

    // 1. Syscall 113: clock_gettime(CLOCK_REALTIME, &timespec)
    sub sp, sp, #16
    mov x0, #0              // CLOCK_REALTIME
    mov x1, sp              // Puntero a la estructura en la pila
    mov w8, #113
    svc #0
    ldr x19, [sp]           // x19 = Segundos desde 1970
    add sp, sp, #16

    // 2. Calcular Días y Tiempo restante
    mov x0, #86400
    udiv x20, x19, x0       // x20 = Días totales
    msub x21, x20, x0, x19  // x21 = Segundos restantes hoy

    // 3. Calcular Horas, Minutos, Segundos
    mov x0, #3600
    udiv x22, x21, x0       // x22 = HH
    msub x21, x22, x0, x21
    mov x0, #60
    udiv x23, x21, x0       // x23 = MM
    msub x24, x23, x0, x21  // x24 = SS

    // 4. Calcular Año (Iterativo)
    mov x25, #1970          // x25 = Año
.Lyear_loop:
    // Determinar si x25 es bisiesto (simplificado para fechas estándar)
    mov x0, #4
    udiv x1, x25, x0
    msub x2, x1, x0, x25
    cbnz x2, .Lnot_leap
    mov x0, #100
    udiv x1, x25, x0
    msub x2, x1, x0, x25
    cbz x2, .Lcheck_400
    b .Lis_leap
.Lcheck_400:
    mov x0, #400
    udiv x1, x25, x0
    msub x2, x1, x0, x25
    cbnz x2, .Lnot_leap
.Lis_leap:
    mov x26, #366
    b .Lcheck_year
.Lnot_leap:
    mov x26, #365
.Lcheck_year:
    cmp x20, x26
    blt .Lyear_done
    sub x20, x20, x26
    add x25, x25, #1
    b .Lyear_loop
.Lyear_done:
    
    // Guardar flag de bisiesto del año actual en x26 (1=si, 0=no)
    cmp x26, #366
    cset x26, eq

    // 5. Calcular Mes (Iterativo)
    mov x27, #1             // x27 = Mes (1-12)
    adr x28, days_in_month
.Lmonth_loop:
    sub x0, x27, #1
    ldrb w29, [x28, x0]     // Días del mes actual
    // Si es Febrero y es bisiesto, ajustar a 29
    cmp x27, #2
    bne .Lcheck_month
    cmp x26, #1
    bne .Lcheck_month
    mov w29, #29
.Lcheck_month:
    cmp x20, x29
    blt .Lmonth_done
    sub x20, x20, x29
    add x27, x27, #1
    b .Lmonth_loop
.Lmonth_done:
    add x20, x20, #1        // x20 = Día del mes (1-31)

    // 6. IMPRIMIR FORMATO YYYY-MM-DD HH:MM:SS
    // Imprimir Año
    mov x0, x25
    bl print_integer
    mov x0, #1
    adr x1, dash_char
    mov x2, #1
    mov w8, #64
    svc #0
    
    // Imprimir Mes
    cmp x27, #10
    bge .Lprint_M
    adr x1, zero_char
    mov x0, #1
    mov x2, #1
    mov w8, #64
    svc #0
.Lprint_M:
    mov x0, x27
    bl print_integer
    
    mov x0, #1
    adr x1, dash_char
    mov x2, #1
    mov w8, #64
    svc #0

    // Imprimir Día
    cmp x20, #10
    bge .Lprint_D
    adr x1, zero_char
    mov x0, #1
    mov x2, #1
    mov w8, #64
    svc #0
.Lprint_D:
    mov x0, x20
    bl print_integer

    mov x0, #1
    adr x1, space_char
    mov x2, #1
    mov w8, #64
    svc #0

    // Imprimir Hora
    cmp x22, #10
    bge .Lprint_HH
    adr x1, zero_char
    mov x0, #1
    mov x2, #1
    mov w8, #64
    svc #0
.Lprint_HH:
    mov x0, x22
    bl print_integer

    mov x0, #1
    adr x1, colon_char
    mov x2, #1
    mov w8, #64
    svc #0

    // Imprimir Minutos
    cmp x23, #10
    bge .Lprint_Min
    adr x1, zero_char
    mov x0, #1
    mov x2, #1
    mov w8, #64
    svc #0
.Lprint_Min:
    mov x0, x23
    bl print_integer

    mov x0, #1
    adr x1, colon_char
    mov x2, #1
    mov w8, #64
    svc #0

    // Imprimir Segundos
    cmp x24, #10
    bge .Lprint_SS
    adr x1, zero_char
    mov x0, #1
    mov x2, #1
    mov w8, #64
    svc #0
.Lprint_SS:
    mov x0, x24
    bl print_integer

    // Fin
    ldp x27, x28, [sp], #16
    ldp x25, x26, [sp], #16
    ldp x23, x24, [sp], #16
    ldp x21, x22, [sp], #16
    ldp x19, x20, [sp], #16
    ldp x29, x30, [sp], #16
    ret
    ',
];

    private const SYMBOLS = [
        'minus_sign' => 'minus_sign: .ascii "-"',
        'dot_char' => 'dot_char: .ascii "."',
        'zero_char' => 'zero_char: .ascii "0"',
        'true_str' => 'true_str: .ascii "true"',
        'false_str' => 'false_str: .ascii "false"',
        'dash_char' => 'dash_char: .ascii "-"',
        'colon_char' => 'colon_char: .ascii ":"',
        'space_char' => 'space_char: .ascii " "',
        'days_in_month' => 'days_in_month: .byte 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31',
        'type_Int_str' => 'type_Int_str: .string "Int"',
        'type_Float_str' => 'type_Float_str: .string "Float"',
        'type_String_str' => 'type_String_str: .string "String"',
        'type_Bool_str' => 'type_Bool_str: .string "Bool"',
        'type_Rune_str' => 'type_Rune_str: .string "Rune"',
        'type_Array_str' => 'type_Array_str: .string "Array"',
    ];
}
