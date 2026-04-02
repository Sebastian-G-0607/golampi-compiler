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
        } elseif ($function === 'print_double') {
            if (!in_array('dot_char', $this->usedSymbols)) {
                $this->usedSymbols[] = 'dot_char';
            }
            if (!in_array('zero_char', $this->usedSymbols)) {
                $this->usedSymbols[] = 'zero_char';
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

        'print_double' => '
print_double:
    stp x29, x30, [sp, #-16]!
    stp x19, x20, [sp, #-16]!
    stp x21, x22, [sp, #-16]!
    stp x23, x24, [sp, #-16]!

    fmov x19, d0
    tst x19, #(1 << 63)
    beq skip_minus

    mov x0, #1
    adr x1, minus_sign
    mov x2, #1
    mov x8, #64
    svc #0

    fneg d0, d0

skip_minus:
    fcvtzs x0, d0
    bl print_integer

    mov x0, #1
    adr x1, dot_char
    mov x2, #1
    mov x8, #64
    svc #0

    frintm d4, d0
    fsub d2, d0, d4

    movz x1, #0x000F, lsl #16
    movk x1, #0x4240, lsl #0
    scvtf d3, x1
    fmul d2, d2, d3

    frintn d2, d2
    fcvtzs x0, d2

    mov x20, x0
    movz x21, #0x0001, lsl #16
    movk x21, #0x86A0, lsl #0
    mov x22, #0
    mov x23, #10

leading_zero_loop:
    udiv x24, x20, x21
    cbnz x24, done_leading_zeros

    mov x0, #1
    adr x1, zero_char
    mov x2, #1
    mov x8, #64
    svc #0

    udiv x21, x21, x23
    add x22, x22, #1
    cmp x21, #0
    beq print_remaining
    b leading_zero_loop

done_leading_zeros:
    mov x0, x20
    bl print_integer
    b exit_function

print_remaining:
    cmp x20, #0
    bne exit_function

exit_function:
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
    ];
}
