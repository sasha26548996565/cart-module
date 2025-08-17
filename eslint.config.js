import pluginJs from '@eslint/js'
import vueTsEslintConfig from '@vue/eslint-config-typescript'
import eslintPluginImport from 'eslint-plugin-import'
import pluginVue from 'eslint-plugin-vue'
import globals from 'globals'
import tseslint from 'typescript-eslint'

/** @type {import('eslint').Linter.Config[]} */
export default [
    {
        files: ['**/*.{js,mjs,cjs,ts,vue}'],
    },
    {
        languageOptions: { globals: globals.browser },
    },
    pluginJs.configs.recommended,
    ...tseslint.configs.recommended,
    ...pluginVue.configs['flat/essential'],
    {
        files: ['**/*.vue'],
        languageOptions: { parserOptions: { parser: tseslint.parser } },
    },
    {
        name: 'app/files-to-ignore',
        ignores: ['**/resources/ts/components/ui/**'],
    },
    ...vueTsEslintConfig(),
    {
        plugins: {
            import: eslintPluginImport,
        },
        rules: {
            'import/order': [
                'error',
                {
                    groups: [
                        ['builtin', 'external'],
                        ['internal', 'parent', 'sibling', 'index'],
                    ],
                    'newlines-between': 'always',
                    alphabetize: { order: 'asc', caseInsensitive: true },
                },
            ],
            'import/no-duplicates': 'error',
        },
    },
    {
        rules: {
            'no-console': ['warn', { allow: ['warn', 'error'] }],
            'no-debugger': 'warn',
            'prefer-const': 'error',
        },
    },
    {
        rules: {
            'vue/no-v-html': 'error',
            'vue/valid-v-slot': 'error',
            'vue/require-prop-types': 'error',
            'vue/no-mutating-props': 'error',
            'vue/v-bind-style': ['error', 'shorthand'],
            'vue/prop-name-casing': ['error', 'camelCase'],
            'vue/max-len': [
                'error',
                {
                    code: 140,
                    template: 160,
                    ignoreTemplateLiterals: true,
                    ignoreStrings: true,
                },
            ],
        },
    },
    {
        rules: {
            '@typescript-eslint/explicit-module-boundary-types': 'warn',
            '@typescript-eslint/no-explicit-any': 'error',
            '@typescript-eslint/explicit-function-return-type': 'warn',
            '@typescript-eslint/no-empty-function': 'warn',
            '@typescript-eslint/no-unused-vars': 'warn',
        },
    },
]
