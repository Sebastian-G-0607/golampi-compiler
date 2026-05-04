<?php

/*
 * Generated from Golampi.g4 by ANTLR 4.13.2
 */

namespace {
	use Antlr\Antlr4\Runtime\Atn\ATN;
	use Antlr\Antlr4\Runtime\Atn\ATNDeserializer;
	use Antlr\Antlr4\Runtime\Atn\ParserATNSimulator;
	use Antlr\Antlr4\Runtime\Dfa\DFA;
	use Antlr\Antlr4\Runtime\Error\Exceptions\FailedPredicateException;
	use Antlr\Antlr4\Runtime\Error\Exceptions\NoViableAltException;
	use Antlr\Antlr4\Runtime\PredictionContexts\PredictionContextCache;
	use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
	use Antlr\Antlr4\Runtime\RuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\TokenStream;
	use Antlr\Antlr4\Runtime\Vocabulary;
	use Antlr\Antlr4\Runtime\VocabularyImpl;
	use Antlr\Antlr4\Runtime\RuntimeMetaData;
	use Antlr\Antlr4\Runtime\Parser;

	final class GolampiParser extends Parser
	{
		public const T__0 = 1, T__1 = 2, T__2 = 3, T__3 = 4, T__4 = 5, T__5 = 6, 
               T__6 = 7, T__7 = 8, T__8 = 9, T__9 = 10, T__10 = 11, T__11 = 12, 
               T__12 = 13, T__13 = 14, T__14 = 15, T__15 = 16, T__16 = 17, 
               T__17 = 18, T__18 = 19, T__19 = 20, T__20 = 21, T__21 = 22, 
               T__22 = 23, T__23 = 24, T__24 = 25, T__25 = 26, T__26 = 27, 
               T__27 = 28, T__28 = 29, T__29 = 30, T__30 = 31, T__31 = 32, 
               T__32 = 33, T__33 = 34, T__34 = 35, T__35 = 36, T__36 = 37, 
               T__37 = 38, T__38 = 39, T__39 = 40, T__40 = 41, T__41 = 42, 
               T__42 = 43, T__43 = 44, T__44 = 45, T__45 = 46, T__46 = 47, 
               T__47 = 48, T__48 = 49, T__49 = 50, T__50 = 51, T__51 = 52, 
               T__52 = 53, T__53 = 54, BOOL = 55, NIL = 56, ID = 57, INT = 58, 
               FLOAT = 59, STRING = 60, RUNE = 61, WS = 62, LINE_COMMENT = 63, 
               BLOCK_COMMENT = 64;

		public const RULE_start = 0, RULE_decl = 1, RULE_inst = 2, RULE_paramList = 3, 
               RULE_param = 4, RULE_returnTypeList = 5, RULE_stmt = 6, RULE_forInit = 7, 
               RULE_case = 8, RULE_expr = 9, RULE_arrayExp = 10, RULE_array = 11, 
               RULE_call = 12, RULE_argList = 13, RULE_arg = 14, RULE_expList = 15, 
               RULE_arrayList = 16, RULE_asgnOp = 17, RULE_primitive = 18, 
               RULE_type = 19;

		/**
		 * @var array<string>
		 */
		public const RULE_NAMES = [
			'start', 'decl', 'inst', 'paramList', 'param', 'returnTypeList', 'stmt', 
			'forInit', 'case', 'expr', 'arrayExp', 'array', 'call', 'argList', 'arg', 
			'expList', 'arrayList', 'asgnOp', 'primitive', 'type'
		];

		/**
		 * @var array<string|null>
		 */
		private const LITERAL_NAMES = [
		    null, "'var'", "','", "'='", "'const'", "'func'", "'('", "')'", "'{'", 
		    "'}'", "':='", "'*'", "'fmt'", "'.'", "'Println'", "'if'", "'else'", 
		    "'switch'", "'default'", "':'", "'for'", "';'", "'in'", "'..'", "'continue'", 
		    "'break'", "'return'", "'case'", "'-'", "'!'", "'/'", "'%'", "'+'", 
		    "'<'", "'>'", "'<='", "'>='", "'=='", "'!='", "'&&'", "'||'", "'++'", 
		    "'--'", "'['", "']'", "'&'", "'+='", "'-='", "'*='", "'/='", "'int'", 
		    "'float'", "'bool'", "'rune'", "'string'", null, "'nil'"
		];

		/**
		 * @var array<string>
		 */
		private const SYMBOLIC_NAMES = [
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, null, null, null, null, null, null, null, null, null, 
		    "BOOL", "NIL", "ID", "INT", "FLOAT", "STRING", "RUNE", "WS", "LINE_COMMENT", 
		    "BLOCK_COMMENT"
		];

		private const SERIALIZED_ATN =
			[4, 1, 64, 391, 2, 0, 7, 0, 2, 1, 7, 1, 2, 2, 7, 2, 2, 3, 7, 3, 2, 4, 
		    7, 4, 2, 5, 7, 5, 2, 6, 7, 6, 2, 7, 7, 7, 2, 8, 7, 8, 2, 9, 7, 9, 
		    2, 10, 7, 10, 2, 11, 7, 11, 2, 12, 7, 12, 2, 13, 7, 13, 2, 14, 7, 
		    14, 2, 15, 7, 15, 2, 16, 7, 16, 2, 17, 7, 17, 2, 18, 7, 18, 2, 19, 
		    7, 19, 1, 0, 4, 0, 42, 8, 0, 11, 0, 12, 0, 43, 1, 0, 1, 0, 1, 1, 1, 
		    1, 1, 1, 1, 1, 5, 1, 52, 8, 1, 10, 1, 12, 1, 55, 9, 1, 1, 1, 1, 1, 
		    1, 1, 1, 1, 1, 1, 5, 1, 62, 8, 1, 10, 1, 12, 1, 65, 9, 1, 3, 1, 67, 
		    8, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 
		    3, 1, 79, 8, 1, 1, 1, 1, 1, 3, 1, 83, 8, 1, 1, 1, 1, 1, 5, 1, 87, 
		    8, 1, 10, 1, 12, 1, 90, 9, 1, 1, 1, 1, 1, 1, 1, 1, 1, 5, 1, 96, 8, 
		    1, 10, 1, 12, 1, 99, 9, 1, 1, 1, 1, 1, 1, 1, 1, 1, 5, 1, 105, 8, 1, 
		    10, 1, 12, 1, 108, 9, 1, 3, 1, 110, 8, 1, 1, 2, 1, 2, 3, 2, 114, 8, 
		    2, 1, 3, 1, 3, 1, 3, 5, 3, 119, 8, 3, 10, 3, 12, 3, 122, 9, 3, 1, 
		    4, 1, 4, 1, 4, 1, 4, 1, 4, 3, 4, 129, 8, 4, 1, 5, 1, 5, 1, 5, 1, 5, 
		    1, 5, 5, 5, 136, 8, 5, 10, 5, 12, 5, 139, 9, 5, 1, 5, 1, 5, 3, 5, 
		    143, 8, 5, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 
		    6, 5, 6, 155, 8, 6, 10, 6, 12, 6, 158, 9, 6, 1, 6, 1, 6, 1, 6, 1, 
		    6, 1, 6, 1, 6, 3, 6, 166, 8, 6, 1, 6, 1, 6, 1, 6, 1, 6, 5, 6, 172, 
		    8, 6, 10, 6, 12, 6, 175, 9, 6, 1, 6, 1, 6, 1, 6, 5, 6, 180, 8, 6, 
		    10, 6, 12, 6, 183, 9, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 
		    1, 6, 1, 6, 1, 6, 5, 6, 195, 8, 6, 10, 6, 12, 6, 198, 9, 6, 1, 6, 
		    1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 5, 6, 206, 8, 6, 10, 6, 12, 6, 209, 
		    9, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 5, 6, 216, 8, 6, 10, 6, 12, 6, 
		    219, 9, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 5, 
		    6, 230, 8, 6, 10, 6, 12, 6, 233, 9, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 
		    6, 1, 6, 3, 6, 241, 8, 6, 3, 6, 243, 8, 6, 1, 7, 1, 7, 3, 7, 247, 
		    8, 7, 1, 8, 1, 8, 1, 8, 1, 8, 5, 8, 253, 8, 8, 10, 8, 12, 8, 256, 
		    9, 8, 1, 8, 1, 8, 5, 8, 260, 8, 8, 10, 8, 12, 8, 263, 9, 8, 1, 9, 
		    1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 
		    1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 3, 9, 282, 8, 9, 1, 9, 1, 9, 1, 9, 1, 
		    9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 
		    9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 4, 9, 308, 
		    8, 9, 11, 9, 12, 9, 309, 1, 9, 1, 9, 1, 9, 1, 9, 5, 9, 316, 8, 9, 
		    10, 9, 12, 9, 319, 9, 9, 1, 10, 1, 10, 1, 10, 1, 11, 1, 11, 1, 11, 
		    3, 11, 327, 8, 11, 1, 11, 3, 11, 330, 8, 11, 1, 11, 1, 11, 1, 12, 
		    1, 12, 3, 12, 336, 8, 12, 1, 12, 1, 12, 1, 12, 1, 12, 1, 12, 3, 12, 
		    343, 8, 12, 1, 13, 1, 13, 1, 13, 5, 13, 348, 8, 13, 10, 13, 12, 13, 
		    351, 9, 13, 1, 14, 1, 14, 1, 14, 3, 14, 356, 8, 14, 1, 15, 1, 15, 
		    1, 15, 5, 15, 361, 8, 15, 10, 15, 12, 15, 364, 9, 15, 1, 16, 1, 16, 
		    1, 16, 5, 16, 369, 8, 16, 10, 16, 12, 16, 372, 9, 16, 1, 17, 1, 17, 
		    1, 18, 1, 18, 1, 19, 1, 19, 1, 19, 1, 19, 1, 19, 4, 19, 383, 8, 19, 
		    11, 19, 12, 19, 384, 1, 19, 1, 19, 3, 19, 389, 8, 19, 1, 19, 0, 1, 
		    18, 20, 0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 30, 
		    32, 34, 36, 38, 0, 6, 2, 0, 11, 11, 30, 31, 2, 0, 28, 28, 32, 32, 
		    1, 0, 33, 36, 1, 0, 37, 38, 2, 0, 3, 3, 46, 49, 1, 0, 50, 54, 441, 
		    0, 41, 1, 0, 0, 0, 2, 109, 1, 0, 0, 0, 4, 113, 1, 0, 0, 0, 6, 115, 
		    1, 0, 0, 0, 8, 128, 1, 0, 0, 0, 10, 142, 1, 0, 0, 0, 12, 242, 1, 0, 
		    0, 0, 14, 246, 1, 0, 0, 0, 16, 248, 1, 0, 0, 0, 18, 281, 1, 0, 0, 
		    0, 20, 320, 1, 0, 0, 0, 22, 323, 1, 0, 0, 0, 24, 342, 1, 0, 0, 0, 
		    26, 344, 1, 0, 0, 0, 28, 355, 1, 0, 0, 0, 30, 357, 1, 0, 0, 0, 32, 
		    365, 1, 0, 0, 0, 34, 373, 1, 0, 0, 0, 36, 375, 1, 0, 0, 0, 38, 388, 
		    1, 0, 0, 0, 40, 42, 3, 2, 1, 0, 41, 40, 1, 0, 0, 0, 42, 43, 1, 0, 
		    0, 0, 43, 41, 1, 0, 0, 0, 43, 44, 1, 0, 0, 0, 44, 45, 1, 0, 0, 0, 
		    45, 46, 5, 0, 0, 1, 46, 1, 1, 0, 0, 0, 47, 48, 5, 1, 0, 0, 48, 53, 
		    5, 57, 0, 0, 49, 50, 5, 2, 0, 0, 50, 52, 5, 57, 0, 0, 51, 49, 1, 0, 
		    0, 0, 52, 55, 1, 0, 0, 0, 53, 51, 1, 0, 0, 0, 53, 54, 1, 0, 0, 0, 
		    54, 56, 1, 0, 0, 0, 55, 53, 1, 0, 0, 0, 56, 66, 3, 38, 19, 0, 57, 
		    58, 5, 3, 0, 0, 58, 63, 3, 18, 9, 0, 59, 60, 5, 2, 0, 0, 60, 62, 3, 
		    18, 9, 0, 61, 59, 1, 0, 0, 0, 62, 65, 1, 0, 0, 0, 63, 61, 1, 0, 0, 
		    0, 63, 64, 1, 0, 0, 0, 64, 67, 1, 0, 0, 0, 65, 63, 1, 0, 0, 0, 66, 
		    57, 1, 0, 0, 0, 66, 67, 1, 0, 0, 0, 67, 110, 1, 0, 0, 0, 68, 69, 5, 
		    4, 0, 0, 69, 70, 5, 57, 0, 0, 70, 71, 3, 38, 19, 0, 71, 72, 5, 3, 
		    0, 0, 72, 73, 3, 18, 9, 0, 73, 110, 1, 0, 0, 0, 74, 75, 5, 5, 0, 0, 
		    75, 76, 5, 57, 0, 0, 76, 78, 5, 6, 0, 0, 77, 79, 3, 6, 3, 0, 78, 77, 
		    1, 0, 0, 0, 78, 79, 1, 0, 0, 0, 79, 80, 1, 0, 0, 0, 80, 82, 5, 7, 
		    0, 0, 81, 83, 3, 10, 5, 0, 82, 81, 1, 0, 0, 0, 82, 83, 1, 0, 0, 0, 
		    83, 84, 1, 0, 0, 0, 84, 88, 5, 8, 0, 0, 85, 87, 3, 4, 2, 0, 86, 85, 
		    1, 0, 0, 0, 87, 90, 1, 0, 0, 0, 88, 86, 1, 0, 0, 0, 88, 89, 1, 0, 
		    0, 0, 89, 91, 1, 0, 0, 0, 90, 88, 1, 0, 0, 0, 91, 110, 5, 9, 0, 0, 
		    92, 97, 5, 57, 0, 0, 93, 94, 5, 2, 0, 0, 94, 96, 5, 57, 0, 0, 95, 
		    93, 1, 0, 0, 0, 96, 99, 1, 0, 0, 0, 97, 95, 1, 0, 0, 0, 97, 98, 1, 
		    0, 0, 0, 98, 100, 1, 0, 0, 0, 99, 97, 1, 0, 0, 0, 100, 101, 5, 10, 
		    0, 0, 101, 106, 3, 18, 9, 0, 102, 103, 5, 2, 0, 0, 103, 105, 3, 18, 
		    9, 0, 104, 102, 1, 0, 0, 0, 105, 108, 1, 0, 0, 0, 106, 104, 1, 0, 
		    0, 0, 106, 107, 1, 0, 0, 0, 107, 110, 1, 0, 0, 0, 108, 106, 1, 0, 
		    0, 0, 109, 47, 1, 0, 0, 0, 109, 68, 1, 0, 0, 0, 109, 74, 1, 0, 0, 
		    0, 109, 92, 1, 0, 0, 0, 110, 3, 1, 0, 0, 0, 111, 114, 3, 2, 1, 0, 
		    112, 114, 3, 12, 6, 0, 113, 111, 1, 0, 0, 0, 113, 112, 1, 0, 0, 0, 
		    114, 5, 1, 0, 0, 0, 115, 120, 3, 8, 4, 0, 116, 117, 5, 2, 0, 0, 117, 
		    119, 3, 8, 4, 0, 118, 116, 1, 0, 0, 0, 119, 122, 1, 0, 0, 0, 120, 
		    118, 1, 0, 0, 0, 120, 121, 1, 0, 0, 0, 121, 7, 1, 0, 0, 0, 122, 120, 
		    1, 0, 0, 0, 123, 124, 5, 57, 0, 0, 124, 129, 3, 38, 19, 0, 125, 126, 
		    5, 57, 0, 0, 126, 127, 5, 11, 0, 0, 127, 129, 3, 38, 19, 0, 128, 123, 
		    1, 0, 0, 0, 128, 125, 1, 0, 0, 0, 129, 9, 1, 0, 0, 0, 130, 143, 3, 
		    38, 19, 0, 131, 132, 5, 6, 0, 0, 132, 137, 3, 38, 19, 0, 133, 134, 
		    5, 2, 0, 0, 134, 136, 3, 38, 19, 0, 135, 133, 1, 0, 0, 0, 136, 139, 
		    1, 0, 0, 0, 137, 135, 1, 0, 0, 0, 137, 138, 1, 0, 0, 0, 138, 140, 
		    1, 0, 0, 0, 139, 137, 1, 0, 0, 0, 140, 141, 5, 7, 0, 0, 141, 143, 
		    1, 0, 0, 0, 142, 130, 1, 0, 0, 0, 142, 131, 1, 0, 0, 0, 143, 11, 1, 
		    0, 0, 0, 144, 145, 5, 12, 0, 0, 145, 146, 5, 13, 0, 0, 146, 147, 5, 
		    14, 0, 0, 147, 148, 5, 6, 0, 0, 148, 149, 3, 26, 13, 0, 149, 150, 
		    5, 7, 0, 0, 150, 243, 1, 0, 0, 0, 151, 243, 3, 18, 9, 0, 152, 156, 
		    5, 8, 0, 0, 153, 155, 3, 4, 2, 0, 154, 153, 1, 0, 0, 0, 155, 158, 
		    1, 0, 0, 0, 156, 154, 1, 0, 0, 0, 156, 157, 1, 0, 0, 0, 157, 159, 
		    1, 0, 0, 0, 158, 156, 1, 0, 0, 0, 159, 243, 5, 9, 0, 0, 160, 161, 
		    5, 15, 0, 0, 161, 162, 3, 18, 9, 0, 162, 165, 3, 12, 6, 0, 163, 164, 
		    5, 16, 0, 0, 164, 166, 3, 12, 6, 0, 165, 163, 1, 0, 0, 0, 165, 166, 
		    1, 0, 0, 0, 166, 243, 1, 0, 0, 0, 167, 168, 5, 17, 0, 0, 168, 169, 
		    3, 18, 9, 0, 169, 173, 5, 8, 0, 0, 170, 172, 3, 16, 8, 0, 171, 170, 
		    1, 0, 0, 0, 172, 175, 1, 0, 0, 0, 173, 171, 1, 0, 0, 0, 173, 174, 
		    1, 0, 0, 0, 174, 176, 1, 0, 0, 0, 175, 173, 1, 0, 0, 0, 176, 177, 
		    5, 18, 0, 0, 177, 181, 5, 19, 0, 0, 178, 180, 3, 4, 2, 0, 179, 178, 
		    1, 0, 0, 0, 180, 183, 1, 0, 0, 0, 181, 179, 1, 0, 0, 0, 181, 182, 
		    1, 0, 0, 0, 182, 184, 1, 0, 0, 0, 183, 181, 1, 0, 0, 0, 184, 185, 
		    5, 9, 0, 0, 185, 243, 1, 0, 0, 0, 186, 187, 5, 20, 0, 0, 187, 188, 
		    3, 14, 7, 0, 188, 189, 5, 21, 0, 0, 189, 190, 3, 18, 9, 0, 190, 191, 
		    5, 21, 0, 0, 191, 192, 3, 18, 9, 0, 192, 196, 5, 8, 0, 0, 193, 195, 
		    3, 4, 2, 0, 194, 193, 1, 0, 0, 0, 195, 198, 1, 0, 0, 0, 196, 194, 
		    1, 0, 0, 0, 196, 197, 1, 0, 0, 0, 197, 199, 1, 0, 0, 0, 198, 196, 
		    1, 0, 0, 0, 199, 200, 5, 9, 0, 0, 200, 243, 1, 0, 0, 0, 201, 202, 
		    5, 20, 0, 0, 202, 203, 3, 18, 9, 0, 203, 207, 5, 8, 0, 0, 204, 206, 
		    3, 4, 2, 0, 205, 204, 1, 0, 0, 0, 206, 209, 1, 0, 0, 0, 207, 205, 
		    1, 0, 0, 0, 207, 208, 1, 0, 0, 0, 208, 210, 1, 0, 0, 0, 209, 207, 
		    1, 0, 0, 0, 210, 211, 5, 9, 0, 0, 211, 243, 1, 0, 0, 0, 212, 213, 
		    5, 20, 0, 0, 213, 217, 5, 8, 0, 0, 214, 216, 3, 4, 2, 0, 215, 214, 
		    1, 0, 0, 0, 216, 219, 1, 0, 0, 0, 217, 215, 1, 0, 0, 0, 217, 218, 
		    1, 0, 0, 0, 218, 220, 1, 0, 0, 0, 219, 217, 1, 0, 0, 0, 220, 243, 
		    5, 9, 0, 0, 221, 222, 5, 20, 0, 0, 222, 223, 5, 57, 0, 0, 223, 224, 
		    5, 22, 0, 0, 224, 225, 3, 18, 9, 0, 225, 226, 5, 23, 0, 0, 226, 227, 
		    3, 18, 9, 0, 227, 231, 5, 8, 0, 0, 228, 230, 3, 4, 2, 0, 229, 228, 
		    1, 0, 0, 0, 230, 233, 1, 0, 0, 0, 231, 229, 1, 0, 0, 0, 231, 232, 
		    1, 0, 0, 0, 232, 234, 1, 0, 0, 0, 233, 231, 1, 0, 0, 0, 234, 235, 
		    5, 9, 0, 0, 235, 243, 1, 0, 0, 0, 236, 243, 5, 24, 0, 0, 237, 243, 
		    5, 25, 0, 0, 238, 240, 5, 26, 0, 0, 239, 241, 3, 30, 15, 0, 240, 239, 
		    1, 0, 0, 0, 240, 241, 1, 0, 0, 0, 241, 243, 1, 0, 0, 0, 242, 144, 
		    1, 0, 0, 0, 242, 151, 1, 0, 0, 0, 242, 152, 1, 0, 0, 0, 242, 160, 
		    1, 0, 0, 0, 242, 167, 1, 0, 0, 0, 242, 186, 1, 0, 0, 0, 242, 201, 
		    1, 0, 0, 0, 242, 212, 1, 0, 0, 0, 242, 221, 1, 0, 0, 0, 242, 236, 
		    1, 0, 0, 0, 242, 237, 1, 0, 0, 0, 242, 238, 1, 0, 0, 0, 243, 13, 1, 
		    0, 0, 0, 244, 247, 3, 2, 1, 0, 245, 247, 3, 18, 9, 0, 246, 244, 1, 
		    0, 0, 0, 246, 245, 1, 0, 0, 0, 247, 15, 1, 0, 0, 0, 248, 249, 5, 27, 
		    0, 0, 249, 254, 3, 18, 9, 0, 250, 251, 5, 2, 0, 0, 251, 253, 3, 18, 
		    9, 0, 252, 250, 1, 0, 0, 0, 253, 256, 1, 0, 0, 0, 254, 252, 1, 0, 
		    0, 0, 254, 255, 1, 0, 0, 0, 255, 257, 1, 0, 0, 0, 256, 254, 1, 0, 
		    0, 0, 257, 261, 5, 19, 0, 0, 258, 260, 3, 4, 2, 0, 259, 258, 1, 0, 
		    0, 0, 260, 263, 1, 0, 0, 0, 261, 259, 1, 0, 0, 0, 261, 262, 1, 0, 
		    0, 0, 262, 17, 1, 0, 0, 0, 263, 261, 1, 0, 0, 0, 264, 265, 6, 9, -1, 
		    0, 265, 266, 5, 28, 0, 0, 266, 282, 3, 18, 9, 21, 267, 268, 5, 29, 
		    0, 0, 268, 282, 3, 18, 9, 20, 269, 270, 5, 6, 0, 0, 270, 271, 3, 18, 
		    9, 0, 271, 272, 5, 7, 0, 0, 272, 282, 1, 0, 0, 0, 273, 282, 5, 58, 
		    0, 0, 274, 282, 5, 59, 0, 0, 275, 282, 5, 55, 0, 0, 276, 282, 5, 60, 
		    0, 0, 277, 282, 5, 61, 0, 0, 278, 282, 5, 56, 0, 0, 279, 282, 5, 57, 
		    0, 0, 280, 282, 3, 20, 10, 0, 281, 264, 1, 0, 0, 0, 281, 267, 1, 0, 
		    0, 0, 281, 269, 1, 0, 0, 0, 281, 273, 1, 0, 0, 0, 281, 274, 1, 0, 
		    0, 0, 281, 275, 1, 0, 0, 0, 281, 276, 1, 0, 0, 0, 281, 277, 1, 0, 
		    0, 0, 281, 278, 1, 0, 0, 0, 281, 279, 1, 0, 0, 0, 281, 280, 1, 0, 
		    0, 0, 282, 317, 1, 0, 0, 0, 283, 284, 10, 18, 0, 0, 284, 285, 7, 0, 
		    0, 0, 285, 316, 3, 18, 9, 19, 286, 287, 10, 17, 0, 0, 287, 288, 7, 
		    1, 0, 0, 288, 316, 3, 18, 9, 18, 289, 290, 10, 16, 0, 0, 290, 291, 
		    7, 2, 0, 0, 291, 316, 3, 18, 9, 17, 292, 293, 10, 15, 0, 0, 293, 294, 
		    7, 3, 0, 0, 294, 316, 3, 18, 9, 16, 295, 296, 10, 14, 0, 0, 296, 297, 
		    5, 39, 0, 0, 297, 316, 3, 18, 9, 15, 298, 299, 10, 13, 0, 0, 299, 
		    300, 5, 40, 0, 0, 300, 316, 3, 18, 9, 14, 301, 302, 10, 12, 0, 0, 
		    302, 303, 3, 34, 17, 0, 303, 304, 3, 18, 9, 12, 304, 316, 1, 0, 0, 
		    0, 305, 307, 10, 19, 0, 0, 306, 308, 3, 24, 12, 0, 307, 306, 1, 0, 
		    0, 0, 308, 309, 1, 0, 0, 0, 309, 307, 1, 0, 0, 0, 309, 310, 1, 0, 
		    0, 0, 310, 316, 1, 0, 0, 0, 311, 312, 10, 11, 0, 0, 312, 316, 5, 41, 
		    0, 0, 313, 314, 10, 10, 0, 0, 314, 316, 5, 42, 0, 0, 315, 283, 1, 
		    0, 0, 0, 315, 286, 1, 0, 0, 0, 315, 289, 1, 0, 0, 0, 315, 292, 1, 
		    0, 0, 0, 315, 295, 1, 0, 0, 0, 315, 298, 1, 0, 0, 0, 315, 301, 1, 
		    0, 0, 0, 315, 305, 1, 0, 0, 0, 315, 311, 1, 0, 0, 0, 315, 313, 1, 
		    0, 0, 0, 316, 319, 1, 0, 0, 0, 317, 315, 1, 0, 0, 0, 317, 318, 1, 
		    0, 0, 0, 318, 19, 1, 0, 0, 0, 319, 317, 1, 0, 0, 0, 320, 321, 3, 38, 
		    19, 0, 321, 322, 3, 22, 11, 0, 322, 21, 1, 0, 0, 0, 323, 326, 5, 8, 
		    0, 0, 324, 327, 3, 30, 15, 0, 325, 327, 3, 32, 16, 0, 326, 324, 1, 
		    0, 0, 0, 326, 325, 1, 0, 0, 0, 327, 329, 1, 0, 0, 0, 328, 330, 5, 
		    2, 0, 0, 329, 328, 1, 0, 0, 0, 329, 330, 1, 0, 0, 0, 330, 331, 1, 
		    0, 0, 0, 331, 332, 5, 9, 0, 0, 332, 23, 1, 0, 0, 0, 333, 335, 5, 6, 
		    0, 0, 334, 336, 3, 26, 13, 0, 335, 334, 1, 0, 0, 0, 335, 336, 1, 0, 
		    0, 0, 336, 337, 1, 0, 0, 0, 337, 343, 5, 7, 0, 0, 338, 339, 5, 43, 
		    0, 0, 339, 340, 3, 18, 9, 0, 340, 341, 5, 44, 0, 0, 341, 343, 1, 0, 
		    0, 0, 342, 333, 1, 0, 0, 0, 342, 338, 1, 0, 0, 0, 343, 25, 1, 0, 0, 
		    0, 344, 349, 3, 28, 14, 0, 345, 346, 5, 2, 0, 0, 346, 348, 3, 28, 
		    14, 0, 347, 345, 1, 0, 0, 0, 348, 351, 1, 0, 0, 0, 349, 347, 1, 0, 
		    0, 0, 349, 350, 1, 0, 0, 0, 350, 27, 1, 0, 0, 0, 351, 349, 1, 0, 0, 
		    0, 352, 353, 5, 45, 0, 0, 353, 356, 3, 18, 9, 0, 354, 356, 3, 18, 
		    9, 0, 355, 352, 1, 0, 0, 0, 355, 354, 1, 0, 0, 0, 356, 29, 1, 0, 0, 
		    0, 357, 362, 3, 18, 9, 0, 358, 359, 5, 2, 0, 0, 359, 361, 3, 18, 9, 
		    0, 360, 358, 1, 0, 0, 0, 361, 364, 1, 0, 0, 0, 362, 360, 1, 0, 0, 
		    0, 362, 363, 1, 0, 0, 0, 363, 31, 1, 0, 0, 0, 364, 362, 1, 0, 0, 0, 
		    365, 370, 3, 22, 11, 0, 366, 367, 5, 2, 0, 0, 367, 369, 3, 22, 11, 
		    0, 368, 366, 1, 0, 0, 0, 369, 372, 1, 0, 0, 0, 370, 368, 1, 0, 0, 
		    0, 370, 371, 1, 0, 0, 0, 371, 33, 1, 0, 0, 0, 372, 370, 1, 0, 0, 0, 
		    373, 374, 7, 4, 0, 0, 374, 35, 1, 0, 0, 0, 375, 376, 7, 5, 0, 0, 376, 
		    37, 1, 0, 0, 0, 377, 389, 3, 36, 18, 0, 378, 379, 5, 43, 0, 0, 379, 
		    380, 3, 18, 9, 0, 380, 381, 5, 44, 0, 0, 381, 383, 1, 0, 0, 0, 382, 
		    378, 1, 0, 0, 0, 383, 384, 1, 0, 0, 0, 384, 382, 1, 0, 0, 0, 384, 
		    385, 1, 0, 0, 0, 385, 386, 1, 0, 0, 0, 386, 387, 3, 36, 18, 0, 387, 
		    389, 1, 0, 0, 0, 388, 377, 1, 0, 0, 0, 388, 382, 1, 0, 0, 0, 389, 
		    39, 1, 0, 0, 0, 42, 43, 53, 63, 66, 78, 82, 88, 97, 106, 109, 113, 
		    120, 128, 137, 142, 156, 165, 173, 181, 196, 207, 217, 231, 240, 242, 
		    246, 254, 261, 281, 309, 315, 317, 326, 329, 335, 342, 349, 355, 362, 
		    370, 384, 388];
		protected static $atn;
		protected static $decisionToDFA;
		protected static $sharedContextCache;

		public function __construct(TokenStream $input)
		{
			parent::__construct($input);

			self::initialize();

			$this->interp = new ParserATNSimulator($this, self::$atn, self::$decisionToDFA, self::$sharedContextCache);
		}

		private static function initialize(): void
		{
			if (self::$atn !== null) {
				return;
			}

			RuntimeMetaData::checkVersion('4.13.2', RuntimeMetaData::VERSION);

			$atn = (new ATNDeserializer())->deserialize(self::SERIALIZED_ATN);

			$decisionToDFA = [];
			for ($i = 0, $count = $atn->getNumberOfDecisions(); $i < $count; $i++) {
				$decisionToDFA[] = new DFA($atn->getDecisionState($i), $i);
			}

			self::$atn = $atn;
			self::$decisionToDFA = $decisionToDFA;
			self::$sharedContextCache = new PredictionContextCache();
		}

		public function getGrammarFileName(): string
		{
			return "Golampi.g4";
		}

		public function getRuleNames(): array
		{
			return self::RULE_NAMES;
		}

		public function getSerializedATN(): array
		{
			return self::SERIALIZED_ATN;
		}

		public function getATN(): ATN
		{
			return self::$atn;
		}

		public function getVocabulary(): Vocabulary
        {
            static $vocabulary;

			return $vocabulary = $vocabulary ?? new VocabularyImpl(self::LITERAL_NAMES, self::SYMBOLIC_NAMES);
        }

		/**
		 * @throws RecognitionException
		 */
		public function start(): Context\StartContext
		{
		    $localContext = new Context\StartContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 0, self::RULE_start);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(41); 
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        do {
		        	$this->setState(40);
		        	$this->decl();
		        	$this->setState(43); 
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        } while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 144115188075855922) !== 0));
		        $this->setState(45);
		        $this->match(self::EOF);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function decl(): Context\DeclContext
		{
		    $localContext = new Context\DeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 2, self::RULE_decl);

		    try {
		        $this->setState(109);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__0:
		            	$localContext = new Context\VarDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(47);
		            	$this->match(self::T__0);
		            	$this->setState(48);
		            	$this->match(self::ID);
		            	$this->setState(53);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while ($_la === self::T__1) {
		            		$this->setState(49);
		            		$this->match(self::T__1);
		            		$this->setState(50);
		            		$this->match(self::ID);
		            		$this->setState(55);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(56);
		            	$this->type();
		            	$this->setState(66);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ($_la === self::T__2) {
		            		$this->setState(57);
		            		$this->match(self::T__2);
		            		$this->setState(58);
		            		$this->recursiveExpr(0);
		            		$this->setState(63);
		            		$this->errorHandler->sync($this);

		            		$_la = $this->input->LA(1);
		            		while ($_la === self::T__1) {
		            			$this->setState(59);
		            			$this->match(self::T__1);
		            			$this->setState(60);
		            			$this->recursiveExpr(0);
		            			$this->setState(65);
		            			$this->errorHandler->sync($this);
		            			$_la = $this->input->LA(1);
		            		}
		            	}
		            	break;

		            case self::T__3:
		            	$localContext = new Context\ConstDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(68);
		            	$this->match(self::T__3);
		            	$this->setState(69);
		            	$this->match(self::ID);
		            	$this->setState(70);
		            	$this->type();
		            	$this->setState(71);
		            	$this->match(self::T__2);
		            	$this->setState(72);
		            	$this->recursiveExpr(0);
		            	break;

		            case self::T__4:
		            	$localContext = new Context\FuncDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(74);
		            	$this->match(self::T__4);
		            	$this->setState(75);
		            	$this->match(self::ID);
		            	$this->setState(76);
		            	$this->match(self::T__5);
		            	$this->setState(78);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ($_la === self::ID) {
		            		$this->setState(77);
		            		$this->paramList();
		            	}
		            	$this->setState(80);
		            	$this->match(self::T__6);
		            	$this->setState(82);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 34911693205143616) !== 0)) {
		            		$this->setState(81);
		            		$this->returnTypeList();
		            	}
		            	$this->setState(84);
		            	$this->match(self::T__7);
		            	$this->setState(88);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		            		$this->setState(85);
		            		$this->inst();
		            		$this->setState(90);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(91);
		            	$this->match(self::T__8);
		            	break;

		            case self::ID:
		            	$localContext = new Context\ShortVarDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(92);
		            	$this->match(self::ID);
		            	$this->setState(97);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while ($_la === self::T__1) {
		            		$this->setState(93);
		            		$this->match(self::T__1);
		            		$this->setState(94);
		            		$this->match(self::ID);
		            		$this->setState(99);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(100);
		            	$this->match(self::T__9);
		            	$this->setState(101);
		            	$this->recursiveExpr(0);
		            	$this->setState(106);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while ($_la === self::T__1) {
		            		$this->setState(102);
		            		$this->match(self::T__1);
		            		$this->setState(103);
		            		$this->recursiveExpr(0);
		            		$this->setState(108);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function inst(): Context\InstContext
		{
		    $localContext = new Context\InstContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 4, self::RULE_inst);

		    try {
		        $this->setState(113);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 10, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(111);
		        	    $this->decl();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(112);
		        	    $this->stmt();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function paramList(): Context\ParamListContext
		{
		    $localContext = new Context\ParamListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 6, self::RULE_paramList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(115);
		        $this->param();
		        $this->setState(120);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::T__1) {
		        	$this->setState(116);
		        	$this->match(self::T__1);
		        	$this->setState(117);
		        	$this->param();
		        	$this->setState(122);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function param(): Context\ParamContext
		{
		    $localContext = new Context\ParamContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 8, self::RULE_param);

		    try {
		        $this->setState(128);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 12, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ValueParamContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(123);
		        	    $this->match(self::ID);
		        	    $this->setState(124);
		        	    $this->type();
		        	break;

		        	case 2:
		        	    $localContext = new Context\RefParamContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(125);
		        	    $this->match(self::ID);
		        	    $this->setState(126);
		        	    $this->match(self::T__10);
		        	    $this->setState(127);
		        	    $this->type();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function returnTypeList(): Context\ReturnTypeListContext
		{
		    $localContext = new Context\ReturnTypeListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 10, self::RULE_returnTypeList);

		    try {
		        $this->setState(142);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__42:
		            case self::T__49:
		            case self::T__50:
		            case self::T__51:
		            case self::T__52:
		            case self::T__53:
		            	$localContext = new Context\SingleReturnContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(130);
		            	$this->type();
		            	break;

		            case self::T__5:
		            	$localContext = new Context\MultipleReturnContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(131);
		            	$this->match(self::T__5);
		            	$this->setState(132);
		            	$this->type();
		            	$this->setState(137);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while ($_la === self::T__1) {
		            		$this->setState(133);
		            		$this->match(self::T__1);
		            		$this->setState(134);
		            		$this->type();
		            		$this->setState(139);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(140);
		            	$this->match(self::T__6);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function stmt(): Context\StmtContext
		{
		    $localContext = new Context\StmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 12, self::RULE_stmt);

		    try {
		        $this->setState(242);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 24, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\PrintlnStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(144);
		        	    $this->match(self::T__11);
		        	    $this->setState(145);
		        	    $this->match(self::T__12);
		        	    $this->setState(146);
		        	    $this->match(self::T__13);
		        	    $this->setState(147);
		        	    $this->match(self::T__5);
		        	    $this->setState(148);
		        	    $this->argList();
		        	    $this->setState(149);
		        	    $this->match(self::T__6);
		        	break;

		        	case 2:
		        	    $localContext = new Context\ExprStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(151);
		        	    $this->recursiveExpr(0);
		        	break;

		        	case 3:
		        	    $localContext = new Context\BlockStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(152);
		        	    $this->match(self::T__7);
		        	    $this->setState(156);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		        	    	$this->setState(153);
		        	    	$this->inst();
		        	    	$this->setState(158);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(159);
		        	    $this->match(self::T__8);
		        	break;

		        	case 4:
		        	    $localContext = new Context\IfStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(160);
		        	    $this->match(self::T__14);
		        	    $this->setState(161);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(162);
		        	    $this->stmt();
		        	    $this->setState(165);
		        	    $this->errorHandler->sync($this);

		        	    switch ($this->getInterpreter()->adaptivePredict($this->input, 16, $this->ctx)) {
		        	        case 1:
		        	    	    $this->setState(163);
		        	    	    $this->match(self::T__15);
		        	    	    $this->setState(164);
		        	    	    $this->stmt();
		        	    	break;
		        	    }
		        	break;

		        	case 5:
		        	    $localContext = new Context\SwitchStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 5);
		        	    $this->setState(167);
		        	    $this->match(self::T__16);
		        	    $this->setState(168);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(169);
		        	    $this->match(self::T__7);
		        	    $this->setState(173);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while ($_la === self::T__26) {
		        	    	$this->setState(170);
		        	    	$this->case_();
		        	    	$this->setState(175);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(176);
		        	    $this->match(self::T__17);
		        	    $this->setState(177);
		        	    $this->match(self::T__18);
		        	    $this->setState(181);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		        	    	$this->setState(178);
		        	    	$this->inst();
		        	    	$this->setState(183);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(184);
		        	    $this->match(self::T__8);
		        	break;

		        	case 6:
		        	    $localContext = new Context\ForStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 6);
		        	    $this->setState(186);
		        	    $this->match(self::T__19);

		        	    $this->setState(187);
		        	    $this->forInit();
		        	    $this->setState(188);
		        	    $this->match(self::T__20);
		        	    $this->setState(189);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(190);
		        	    $this->match(self::T__20);
		        	    $this->setState(191);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(192);
		        	    $this->match(self::T__7);
		        	    $this->setState(196);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		        	    	$this->setState(193);
		        	    	$this->inst();
		        	    	$this->setState(198);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(199);
		        	    $this->match(self::T__8);
		        	break;

		        	case 7:
		        	    $localContext = new Context\WhileStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 7);
		        	    $this->setState(201);
		        	    $this->match(self::T__19);
		        	    $this->setState(202);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(203);
		        	    $this->match(self::T__7);
		        	    $this->setState(207);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		        	    	$this->setState(204);
		        	    	$this->inst();
		        	    	$this->setState(209);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(210);
		        	    $this->match(self::T__8);
		        	break;

		        	case 8:
		        	    $localContext = new Context\InfiniteForStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 8);
		        	    $this->setState(212);
		        	    $this->match(self::T__19);
		        	    $this->setState(213);
		        	    $this->match(self::T__7);
		        	    $this->setState(217);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		        	    	$this->setState(214);
		        	    	$this->inst();
		        	    	$this->setState(219);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(220);
		        	    $this->match(self::T__8);
		        	break;

		        	case 9:
		        	    $localContext = new Context\RangeForStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 9);
		        	    $this->setState(221);
		        	    $this->match(self::T__19);
		        	    $this->setState(222);
		        	    $this->match(self::ID);
		        	    $this->setState(223);
		        	    $this->match(self::T__21);
		        	    $this->setState(224);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(225);
		        	    $this->match(self::T__22);
		        	    $this->setState(226);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(227);
		        	    $this->match(self::T__7);
		        	    $this->setState(231);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		        	    	$this->setState(228);
		        	    	$this->inst();
		        	    	$this->setState(233);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(234);
		        	    $this->match(self::T__8);
		        	break;

		        	case 10:
		        	    $localContext = new Context\ContinueStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 10);
		        	    $this->setState(236);
		        	    $this->match(self::T__23);
		        	break;

		        	case 11:
		        	    $localContext = new Context\BreakStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 11);
		        	    $this->setState(237);
		        	    $this->match(self::T__24);
		        	break;

		        	case 12:
		        	    $localContext = new Context\ReturnStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 12);
		        	    $this->setState(238);
		        	    $this->match(self::T__25);
		        	    $this->setState(240);
		        	    $this->errorHandler->sync($this);

		        	    switch ($this->getInterpreter()->adaptivePredict($this->input, 23, $this->ctx)) {
		        	        case 1:
		        	    	    $this->setState(239);
		        	    	    $this->expList();
		        	    	break;
		        	    }
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forInit(): Context\ForInitContext
		{
		    $localContext = new Context\ForInitContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 14, self::RULE_forInit);

		    try {
		        $this->setState(246);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 25, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(244);
		        	    $this->decl();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(245);
		        	    $this->recursiveExpr(0);
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function case_(): Context\CaseContext
		{
		    $localContext = new Context\CaseContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 16, self::RULE_case);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(248);
		        $this->match(self::T__26);
		        $this->setState(249);
		        $this->recursiveExpr(0);
		        $this->setState(254);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::T__1) {
		        	$this->setState(250);
		        	$this->match(self::T__1);
		        	$this->setState(251);
		        	$this->recursiveExpr(0);
		        	$this->setState(256);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(257);
		        $this->match(self::T__18);
		        $this->setState(261);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610568915537531250) !== 0)) {
		        	$this->setState(258);
		        	$this->inst();
		        	$this->setState(263);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function expr(): Context\ExprContext
		{
			return $this->recursiveExpr(0);
		}

		/**
		 * @throws RecognitionException
		 */
		private function recursiveExpr(int $precedence): Context\ExprContext
		{
			$parentContext = $this->ctx;
			$parentState = $this->getState();
			$localContext = new Context\ExprContext($this->ctx, $parentState);
			$previousContext = $localContext;
			$startState = 18;
			$this->enterRecursionRule($localContext, 18, self::RULE_expr, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$this->setState(281);
				$this->errorHandler->sync($this);

				switch ($this->input->LA(1)) {
				    case self::T__27:
				    	$localContext = new Context\NegateContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;

				    	$this->setState(265);
				    	$this->match(self::T__27);
				    	$this->setState(266);
				    	$this->recursiveExpr(21);
				    	break;

				    case self::T__28:
				    	$localContext = new Context\NotContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(267);
				    	$this->match(self::T__28);
				    	$this->setState(268);
				    	$this->recursiveExpr(20);
				    	break;

				    case self::T__5:
				    	$localContext = new Context\ParensContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(269);
				    	$this->match(self::T__5);
				    	$this->setState(270);
				    	$this->recursiveExpr(0);
				    	$this->setState(271);
				    	$this->match(self::T__6);
				    	break;

				    case self::INT:
				    	$localContext = new Context\IntContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(273);
				    	$this->match(self::INT);
				    	break;

				    case self::FLOAT:
				    	$localContext = new Context\FloatContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(274);
				    	$this->match(self::FLOAT);
				    	break;

				    case self::BOOL:
				    	$localContext = new Context\BoolContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(275);
				    	$this->match(self::BOOL);
				    	break;

				    case self::STRING:
				    	$localContext = new Context\StringContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(276);
				    	$this->match(self::STRING);
				    	break;

				    case self::RUNE:
				    	$localContext = new Context\RuneContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(277);
				    	$this->match(self::RUNE);
				    	break;

				    case self::NIL:
				    	$localContext = new Context\NilContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(278);
				    	$this->match(self::NIL);
				    	break;

				    case self::ID:
				    	$localContext = new Context\IdContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(279);
				    	$this->match(self::ID);
				    	break;

				    case self::T__42:
				    case self::T__49:
				    case self::T__50:
				    case self::T__51:
				    case self::T__52:
				    case self::T__53:
				    	$localContext = new Context\ArrayExprContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(280);
				    	$this->arrayExp();
				    	break;

				default:
					throw new NoViableAltException($this);
				}
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(317);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$this->setState(315);
						$this->errorHandler->sync($this);

						switch ($this->getInterpreter()->adaptivePredict($this->input, 30, $this->ctx)) {
							case 1:
							    $localContext = new Context\MulDivModContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(283);

							    if (!($this->precpred($this->ctx, 18))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 18)");
							    }
							    $this->setState(284);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 3221227520) !== 0))) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(285);
							    $this->recursiveExpr(19);
							break;

							case 2:
							    $localContext = new Context\AddSubContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(286);

							    if (!($this->precpred($this->ctx, 17))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 17)");
							    }
							    $this->setState(287);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!($_la === self::T__27 || $_la === self::T__31)) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(288);
							    $this->recursiveExpr(18);
							break;

							case 3:
							    $localContext = new Context\RelationalContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(289);

							    if (!($this->precpred($this->ctx, 16))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 16)");
							    }
							    $this->setState(290);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 128849018880) !== 0))) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(291);
							    $this->recursiveExpr(17);
							break;

							case 4:
							    $localContext = new Context\EqualityContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(292);

							    if (!($this->precpred($this->ctx, 15))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 15)");
							    }
							    $this->setState(293);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!($_la === self::T__36 || $_la === self::T__37)) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(294);
							    $this->recursiveExpr(16);
							break;

							case 5:
							    $localContext = new Context\AndContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(295);

							    if (!($this->precpred($this->ctx, 14))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 14)");
							    }
							    $this->setState(296);
							    $localContext->op = $this->match(self::T__38);
							    $this->setState(297);
							    $this->recursiveExpr(15);
							break;

							case 6:
							    $localContext = new Context\OrContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(298);

							    if (!($this->precpred($this->ctx, 13))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 13)");
							    }
							    $this->setState(299);
							    $localContext->op = $this->match(self::T__39);
							    $this->setState(300);
							    $this->recursiveExpr(14);
							break;

							case 7:
							    $localContext = new Context\AssignContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(301);

							    if (!($this->precpred($this->ctx, 12))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 12)");
							    }
							    $this->setState(302);
							    $this->asgnOp();
							    $this->setState(303);
							    $this->recursiveExpr(12);
							break;

							case 8:
							    $localContext = new Context\CalleeContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(305);

							    if (!($this->precpred($this->ctx, 19))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 19)");
							    }
							    $this->setState(307); 
							    $this->errorHandler->sync($this);

							    $alt = 1;

							    do {
							    	switch ($alt) {
							    	case 1:
							    		$this->setState(306);
							    		$this->call();
							    		break;
							    	default:
							    		throw new NoViableAltException($this);
							    	}

							    	$this->setState(309); 
							    	$this->errorHandler->sync($this);

							    	$alt = $this->getInterpreter()->adaptivePredict($this->input, 29, $this->ctx);
							    } while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER);
							break;

							case 9:
							    $localContext = new Context\PostIncContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(311);

							    if (!($this->precpred($this->ctx, 11))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 11)");
							    }
							    $this->setState(312);
							    $this->match(self::T__40);
							break;

							case 10:
							    $localContext = new Context\PostDecContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(313);

							    if (!($this->precpred($this->ctx, 10))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 10)");
							    }
							    $this->setState(314);
							    $this->match(self::T__41);
							break;
						} 
					}

					$this->setState(319);
					$this->errorHandler->sync($this);

					$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);
				}
			} catch (RecognitionException $exception) {
				$localContext->exception = $exception;
				$this->errorHandler->reportError($this, $exception);
				$this->errorHandler->recover($this, $exception);
			} finally {
				$this->unrollRecursionContexts($parentContext);
			}

			return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function arrayExp(): Context\ArrayExpContext
		{
		    $localContext = new Context\ArrayExpContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 20, self::RULE_arrayExp);

		    try {
		        $localContext = new Context\ArrayLiteralExprContext($localContext);
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(320);
		        $this->type();
		        $this->setState(321);
		        $this->array_();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function array_(): Context\ArrayContext
		{
		    $localContext = new Context\ArrayContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 22, self::RULE_array);

		    try {
		        $localContext = new Context\ArrayLiteralContext($localContext);
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(323);
		        $this->match(self::T__7);
		        $this->setState(326);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__5:
		            case self::T__27:
		            case self::T__28:
		            case self::T__42:
		            case self::T__49:
		            case self::T__50:
		            case self::T__51:
		            case self::T__52:
		            case self::T__53:
		            case self::BOOL:
		            case self::NIL:
		            case self::ID:
		            case self::INT:
		            case self::FLOAT:
		            case self::STRING:
		            case self::RUNE:
		            	$this->setState(324);
		            	$this->expList();
		            	break;

		            case self::T__7:
		            	$this->setState(325);
		            	$this->arrayList();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		        $this->setState(329);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::T__1) {
		        	$this->setState(328);
		        	$this->match(self::T__1);
		        }
		        $this->setState(331);
		        $this->match(self::T__8);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function call(): Context\CallContext
		{
		    $localContext = new Context\CallContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 24, self::RULE_call);

		    try {
		        $this->setState(342);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__5:
		            	$localContext = new Context\FuncCallContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(333);
		            	$this->match(self::T__5);
		            	$this->setState(335);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4610604099790962752) !== 0)) {
		            		$this->setState(334);
		            		$this->argList();
		            	}
		            	$this->setState(337);
		            	$this->match(self::T__6);
		            	break;

		            case self::T__42:
		            	$localContext = new Context\ArrayAccessContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(338);
		            	$this->match(self::T__42);
		            	$this->setState(339);
		            	$this->recursiveExpr(0);
		            	$this->setState(340);
		            	$this->match(self::T__43);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function argList(): Context\ArgListContext
		{
		    $localContext = new Context\ArgListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 26, self::RULE_argList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(344);
		        $this->arg();
		        $this->setState(349);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::T__1) {
		        	$this->setState(345);
		        	$this->match(self::T__1);
		        	$this->setState(346);
		        	$this->arg();
		        	$this->setState(351);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function arg(): Context\ArgContext
		{
		    $localContext = new Context\ArgContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 28, self::RULE_arg);

		    try {
		        $this->setState(355);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__44:
		            	$localContext = new Context\RefArgContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(352);
		            	$this->match(self::T__44);
		            	$this->setState(353);
		            	$this->recursiveExpr(0);
		            	break;

		            case self::T__5:
		            case self::T__27:
		            case self::T__28:
		            case self::T__42:
		            case self::T__49:
		            case self::T__50:
		            case self::T__51:
		            case self::T__52:
		            case self::T__53:
		            case self::BOOL:
		            case self::NIL:
		            case self::ID:
		            case self::INT:
		            case self::FLOAT:
		            case self::STRING:
		            case self::RUNE:
		            	$localContext = new Context\ValArgContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(354);
		            	$this->recursiveExpr(0);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function expList(): Context\ExpListContext
		{
		    $localContext = new Context\ExpListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 30, self::RULE_expList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(357);
		        $this->recursiveExpr(0);
		        $this->setState(362);
		        $this->errorHandler->sync($this);

		        $alt = $this->getInterpreter()->adaptivePredict($this->input, 38, $this->ctx);

		        while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		        	if ($alt === 1) {
		        		$this->setState(358);
		        		$this->match(self::T__1);
		        		$this->setState(359);
		        		$this->recursiveExpr(0); 
		        	}

		        	$this->setState(364);
		        	$this->errorHandler->sync($this);

		        	$alt = $this->getInterpreter()->adaptivePredict($this->input, 38, $this->ctx);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function arrayList(): Context\ArrayListContext
		{
		    $localContext = new Context\ArrayListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 32, self::RULE_arrayList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(365);
		        $this->array_();
		        $this->setState(370);
		        $this->errorHandler->sync($this);

		        $alt = $this->getInterpreter()->adaptivePredict($this->input, 39, $this->ctx);

		        while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		        	if ($alt === 1) {
		        		$this->setState(366);
		        		$this->match(self::T__1);
		        		$this->setState(367);
		        		$this->array_(); 
		        	}

		        	$this->setState(372);
		        	$this->errorHandler->sync($this);

		        	$alt = $this->getInterpreter()->adaptivePredict($this->input, 39, $this->ctx);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function asgnOp(): Context\AsgnOpContext
		{
		    $localContext = new Context\AsgnOpContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 34, self::RULE_asgnOp);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(373);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 1055531162664968) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function primitive(): Context\PrimitiveContext
		{
		    $localContext = new Context\PrimitiveContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 36, self::RULE_primitive);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(375);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 34902897112121344) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function type(): Context\TypeContext
		{
		    $localContext = new Context\TypeContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 38, self::RULE_type);

		    try {
		        $this->setState(388);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__49:
		            case self::T__50:
		            case self::T__51:
		            case self::T__52:
		            case self::T__53:
		            	$localContext = new Context\PrimitiveTypeContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(377);
		            	$this->primitive();
		            	break;

		            case self::T__42:
		            	$localContext = new Context\ArrayTypeAltContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(382); 
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	do {
		            		$this->setState(378);
		            		$this->match(self::T__42);
		            		$this->setState(379);
		            		$this->recursiveExpr(0);
		            		$this->setState(380);
		            		$this->match(self::T__43);
		            		$this->setState(384); 
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	} while ($_la === self::T__42);
		            	$this->setState(386);
		            	$this->primitive();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		public function sempred(?RuleContext $localContext, int $ruleIndex, int $predicateIndex): bool
		{
			switch ($ruleIndex) {
					case 9:
						return $this->sempredExpr($localContext, $predicateIndex);

				default:
					return true;
				}
		}

		private function sempredExpr(?Context\ExprContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 0:
			        return $this->precpred($this->ctx, 18);

			    case 1:
			        return $this->precpred($this->ctx, 17);

			    case 2:
			        return $this->precpred($this->ctx, 16);

			    case 3:
			        return $this->precpred($this->ctx, 15);

			    case 4:
			        return $this->precpred($this->ctx, 14);

			    case 5:
			        return $this->precpred($this->ctx, 13);

			    case 6:
			        return $this->precpred($this->ctx, 12);

			    case 7:
			        return $this->precpred($this->ctx, 19);

			    case 8:
			        return $this->precpred($this->ctx, 11);

			    case 9:
			        return $this->precpred($this->ctx, 10);
			}

			return true;
		}
	}
}

namespace Context {
	use Antlr\Antlr4\Runtime\ParserRuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;
	use Antlr\Antlr4\Runtime\Tree\TerminalNode;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeListener;
	use GolampiParser;
	use GolampiVisitor;

	class StartContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_start;
	    }

	    public function EOF(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::EOF, 0);
	    }

	    /**
	     * @return array<DeclContext>|DeclContext|null
	     */
	    public function decl(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(DeclContext::class);
	    	}

	        return $this->getTypedRuleContext(DeclContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStart($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class DeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_decl;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class VarDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function ID(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::ID);
	    	}

	        return $this->getToken(GolampiParser::ID, $index);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitVarDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ConstDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitConstDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class FuncDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function paramList(): ?ParamListContext
	    {
	    	return $this->getTypedRuleContext(ParamListContext::class, 0);
	    }

	    public function returnTypeList(): ?ReturnTypeListContext
	    {
	    	return $this->getTypedRuleContext(ReturnTypeListContext::class, 0);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFuncDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ShortVarDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function ID(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::ID);
	    	}

	        return $this->getToken(GolampiParser::ID, $index);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitShortVarDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class InstContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_inst;
	    }

	    public function decl(): ?DeclContext
	    {
	    	return $this->getTypedRuleContext(DeclContext::class, 0);
	    }

	    public function stmt(): ?StmtContext
	    {
	    	return $this->getTypedRuleContext(StmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_paramList;
	    }

	    /**
	     * @return array<ParamContext>|ParamContext|null
	     */
	    public function param(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ParamContext::class);
	    	}

	        return $this->getTypedRuleContext(ParamContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParamList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_param;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class RefParamContext extends ParamContext
	{
		public function __construct(ParamContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRefParam($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ValueParamContext extends ParamContext
	{
		public function __construct(ParamContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitValueParam($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ReturnTypeListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_returnTypeList;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class MultipleReturnContext extends ReturnTypeListContext
	{
		public function __construct(ReturnTypeListContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<TypeContext>|TypeContext|null
	     */
	    public function type(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(TypeContext::class);
	    	}

	        return $this->getTypedRuleContext(TypeContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitMultipleReturn($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SingleReturnContext extends ReturnTypeListContext
	{
		public function __construct(ReturnTypeListContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSingleReturn($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class StmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_stmt;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ContinueStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitContinueStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SwitchStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<CaseContext>|CaseContext|null
	     */
	    public function case(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(CaseContext::class);
	    	}

	        return $this->getTypedRuleContext(CaseContext::class, $index);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSwitchStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IfStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<StmtContext>|StmtContext|null
	     */
	    public function stmt(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(StmtContext::class);
	    	}

	        return $this->getTypedRuleContext(StmtContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExprStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class PrintlnStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function argList(): ?ArgListContext
	    {
	    	return $this->getTypedRuleContext(ArgListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrintlnStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class WhileStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitWhileStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class InfiniteForStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitInfiniteForStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BreakStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBreakStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BlockStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBlockStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RangeForStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRangeForStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function forInit(): ?ForInitContext
	    {
	    	return $this->getTypedRuleContext(ForInitContext::class, 0);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ReturnStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expList(): ?ExpListContext
	    {
	    	return $this->getTypedRuleContext(ExpListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForInitContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forInit;
	    }

	    public function decl(): ?DeclContext
	    {
	    	return $this->getTypedRuleContext(DeclContext::class, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInit($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CaseContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_case;
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCase($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExprContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_expr;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class CalleeContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<CallContext>|CallContext|null
	     */
	    public function call(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(CallContext::class);
	    	}

	        return $this->getTypedRuleContext(CallContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCallee($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class OrContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitOr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class PostDecContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPostDec($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AddSubContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAddSub($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ParensContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParens($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RelationalContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRelational($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StringContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function STRING(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STRING, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitString($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IntContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function INT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitInt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class NilContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function NIL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::NIL, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitNil($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class FloatContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function FLOAT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FLOAT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFloat($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class NotContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitNot($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ArrayExprContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function arrayExp(): ?ArrayExpContext
	    {
	    	return $this->getTypedRuleContext(ArrayExpContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class MulDivModContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitMulDivMod($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BoolContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function BOOL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::BOOL, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBool($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AndContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAnd($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class PostIncContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPostInc($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AssignContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function asgnOp(): ?AsgnOpContext
	    {
	    	return $this->getTypedRuleContext(AsgnOpContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class NegateContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitNegate($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IdContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitId($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class EqualityContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitEquality($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RuneContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function RUNE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RUNE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRune($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArrayExpContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_arrayExp;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ArrayLiteralExprContext extends ArrayExpContext
	{
		public function __construct(ArrayExpContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function array(): ?ArrayContext
	    {
	    	return $this->getTypedRuleContext(ArrayContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayLiteralExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArrayContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_array;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ArrayLiteralContext extends ArrayContext
	{
		public function __construct(ArrayContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expList(): ?ExpListContext
	    {
	    	return $this->getTypedRuleContext(ExpListContext::class, 0);
	    }

	    public function arrayList(): ?ArrayListContext
	    {
	    	return $this->getTypedRuleContext(ArrayListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayLiteral($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CallContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_call;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class FuncCallContext extends CallContext
	{
		public function __construct(CallContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function argList(): ?ArgListContext
	    {
	    	return $this->getTypedRuleContext(ArgListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFuncCall($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ArrayAccessContext extends CallContext
	{
		public function __construct(CallContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayAccess($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArgListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_argList;
	    }

	    /**
	     * @return array<ArgContext>|ArgContext|null
	     */
	    public function arg(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ArgContext::class);
	    	}

	        return $this->getTypedRuleContext(ArgContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArgList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArgContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_arg;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ValArgContext extends ArgContext
	{
		public function __construct(ArgContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitValArg($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RefArgContext extends ArgContext
	{
		public function __construct(ArgContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRefArg($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExpListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_expList;
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExpList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArrayListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_arrayList;
	    }

	    /**
	     * @return array<ArrayContext>|ArrayContext|null
	     */
	    public function array(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ArrayContext::class);
	    	}

	        return $this->getTypedRuleContext(ArrayContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AsgnOpContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_asgnOp;
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAsgnOp($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class PrimitiveContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_primitive;
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrimitive($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class TypeContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_type;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ArrayTypeAltContext extends TypeContext
	{
		public function __construct(TypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primitive(): ?PrimitiveContext
	    {
	    	return $this->getTypedRuleContext(PrimitiveContext::class, 0);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayTypeAlt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class PrimitiveTypeContext extends TypeContext
	{
		public function __construct(TypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primitive(): ?PrimitiveContext
	    {
	    	return $this->getTypedRuleContext(PrimitiveContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrimitiveType($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 
}