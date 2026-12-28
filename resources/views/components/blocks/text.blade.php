@props(['data'])

<x-markdown :text="$data['body'] ?? ''" />
