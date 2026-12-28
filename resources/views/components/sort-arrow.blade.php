@props(['column'])

<span class="inline-block w-4 text-center text-soft" aria-hidden="true"
    x-text="{ ascending: '↑', descending: '↓', none: '↕' }[sorted('{{ $column }}')]"></span>
