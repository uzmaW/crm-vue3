<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude('vendor')
    ->exclude('runtime')
    ->exclude('node_modules')
    ->exclude('docs')
    ->name('*.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        // Core
        '@PER-CS2.0' => true,
        '@PER-CS2.0:risky' => true,
        '@PHP82Migration' => true,

        // Imports
        'ordered_imports' => [
            'sort_algorithm' => 'alpha',
            'imports_order' => ['class', 'function', 'const'],
        ],
        'no_unused_imports' => true,
        'fully_qualified_strict_types' => true,
        'global_namespace_import' => [
            'import_classes' => true,
            'import_functions' => false,
            'import_constants' => false,
        ],

        // Spacing
        'binary_operator_spaces' => [
            'default' => 'single_space',
        ],
        'concat_space' => [
            'spacing' => 'one',
        ],
        'unary_operator_spaces' => [
            'only_dec_inc' => false,
        ],
        'object_operator_without_whitespace' => true,
        'no_spaces_around_offset' => true,
        'type_declaration_spaces' => true,

        // Braces and Control Structure
        'braces_position' => [
            'functions_opening_brace' => 'next_line_unless_newline_at_signature_end',
            'classes_opening_brace' => 'next_line_unless_newline_at_signature_end',
            'control_structures_opening_brace' => 'next_line_unless_newline_at_signature_end',
            'anonymous_functions_opening_brace' => 'same_line',
            'anonymous_classes_opening_brace' => 'next_line_unless_newline_at_signature_end',
        ],
        'control_structure_braces' => true,
        'control_structure_continuation_position' => [
            'position' => 'same_line',
        ],
        'declare_parentheses' => true,
        'no_multiple_statements_per_line' => true,
        'switch_case_semicolon_to_colon' => true,
        'switch_case_space' => true,

        // Spacing (continued)
        'spaces_inside_parentheses' => [
            'space' => 'single',
        ],

        // Namespace and Use
        'no_whitespace_before_comma_in_array' => true,
        'trim_array_spaces' => true,
        'whitespace_after_comma_in_array' => true,

        // PHPDoc
        'phpdoc_align' => [
            'align' => 'left',
        ],
        'phpdoc_annotation_without_dot' => true,
        'phpdoc_indent' => true,
        'phpdoc_no_access' => true,
        'phpdoc_no_package' => true,
        'phpdoc_order' => true,
        'phpdoc_separation' => true,
        'phpdoc_summary' => true,
        'phpdoc_to_comment' => [
            'ignored_tags' => ['@var', '@param', '@return', '@throws', '@deprecated'],
        ],
        'phpdoc_trim' => true,
        'phpdoc_types_order' => [
            'null_adjustment' => 'always_last',
            'sort_algorithm' => 'none',
        ],
        'phpdoc_var_annotation_correct_order' => true,
        'phpdoc_var_without_name' => true,

        // Return Type
        'declare_strict_types' => true,
        'return_type_declaration' => [
            'space_before' => 'none',
        ],

        // String
        'simple_to_complex_string_variable' => true,
        'explicit_string_variable' => true,
        'string_implicit_backslashes' => [
            'single_quoted' => 'ignore',
            'heredoc' => 'escape',
            'double_quoted' => 'escape',
        ],

        // List
        'list_syntax' => [
            'syntax' => 'short',
        ],

        // Array
        'array_syntax' => [
            'syntax' => 'short',
        ],

        // Class
        'class_attributes_separation' => [
            'elements' => [
                'const' => 'one',
                'method' => 'one',
                'property' => 'one',
            ],
        ],
        'class_definition' => [
            'single_line' => true,
            'space_before_parenthesis' => false,
            'inline_constructor_arguments' => false,
        ],

        // Function
        'function_declaration' => [
            'closure_function_spacing' => 'one',
            'closure_fn_spacing' => 'one',
        ],
        'method_argument_space' => [
            'on_multiline' => 'ensure_fully_multiline',
            'keep_multiple_spaces_after_comma' => false,
        ],

        // Variable
        'no_unneeded_control_parentheses' => [
            'statements' => ['break', 'clone', 'continue', 'echo_print', 'negative_instanceof', 'others', 'return', 'switch_case', 'yield'],
        ],
        'no_useless_else' => true,
        'no_useless_return' => true,
        'no_whitespace_in_blank_line' => true,
        'single_blank_line_at_eof' => true,
        'single_trait_insert_per_statement' => true,

        // Migration
        'modernize_strpos' => true,

        // Yii2 specific
        'yoda_style' => [
            'always_move_variable' => false,
            'equal' => false,
            'identical' => false,
            'less_and_greater' => false,
        ],
    ])
    ->setIndent("    ")
    ->setLineEnding("\n")
    ->setFinder($finder);
