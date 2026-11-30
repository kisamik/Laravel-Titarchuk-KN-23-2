@props(['note'])
@php($classes = ['low' => 'badge-success', 'medium' => 'badge-warning', 'high' => 'badge-error'])
<span {{ $attributes->class(['badge badge-sm', $classes[$note->priority] ?? 'badge-ghost']) }}>{{ $note->priorityLabel() }}</span>
