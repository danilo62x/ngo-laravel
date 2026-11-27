@props([
    'status' => '',
    'kind' => 'campaignStatus',
])
{{-- Status badge (mirrors StatusPill.tsx). $status is a literal string; $kind is the i18n namespace. --}}
@php($color = [
    'ativa' => 'brand', 'concluida' => 'success', 'rascunho' => 'gray',
    'confirmada' => 'success', 'pendente' => 'warning', 'falha' => 'error',
    'andamento' => 'brand', 'planejado' => 'warning', 'concluido' => 'success',
][$status] ?? 'gray')
<x-ui.badge :color="$color" dot>
    <span x-text="$t('{{ $kind }}.{{ $status }}')"></span>
</x-ui.badge>
