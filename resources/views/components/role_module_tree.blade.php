
@props([
    'modules',
    'role',
    'assigned_module_ids'  => [],
    'assigned_permissions' => [],
    'depth'                => 0
])

@php
    // Read from globally shared data — bypasses prop serialization issue
    $assigned_module_ids  = (array) ($global_module_ids  ?? $assigned_module_ids  ?? []);
    $assigned_permissions = (array) ($global_module_perm ?? $assigned_permissions ?? []);
@endphp

@foreach($modules as $module)

<tr class="module-row role-group-{{ $role->id }} depth-{{ $depth }}"
    data-depth="{{ $depth }}"
    data-module-id="{{ $module->id }}"
    data-parent-id="{{ $module->parent_id ?? '' }}"
    data-role-id="{{ $role->id }}"
    style="display:none;">

    {{-- Module Name + Toggle --}}
    <td style="padding-left: {{ ($depth * 25) + 15 }}px;">
        <input
            type="checkbox"
            name="module_ids[]"
            value="{{ $module->id }}"
            class="module_cb role_{{ $role->id }}_module"
            data-role-id="{{ $role->id }}"
            data-module-id="{{ $module->id }}"
            data-parent-id="{{ $module->parent_id ?? '' }}"
            onclick="event.stopPropagation()"
            {{ in_array($module->id, (array)$assigned_module_ids) ? 'checked' : '' }}
        >
        @if($module->children->isNotEmpty())
            <span class="toggle-arrow module-toggle"
                data-module-id="{{ $module->id }}"
                data-role-id="{{ $role->id }}"
                data-open="0"
                style="cursor:pointer; font-size:11px; width:16px; display:inline-block;">
                ▶
            </span>
        @endif
        &nbsp;{{ $module->name }}
    </td>

    {{-- Create --}}
    <td class="text-center">
        <input type="checkbox"
            name="perm[{{ $module->id }}][can_create]"
            class="perm_cb perm_create role_{{ $role->id }}_create"
            onclick="event.stopPropagation()"
            {{ !empty($assigned_permissions[$module->id]['can_create'] ?? null) ? 'checked' : '' }}
        >
    </td>

    {{-- Edit --}}
    <td class="text-center">
        <input type="checkbox"
            name="perm[{{ $module->id }}][can_edit]"
            class="perm_cb perm_edit role_{{ $role->id }}_edit"
            onclick="event.stopPropagation()"
            {{ !empty($assigned_permissions[$module->id]['can_edit'] ?? null) ? 'checked' : '' }}
        >
    </td>

    {{-- Delete --}}
    <td class="text-center">
        <input type="checkbox"
            name="perm[{{ $module->id }}][can_delete]"
            class="perm_cb perm_delete role_{{ $role->id }}_delete"
            onclick="event.stopPropagation()"
            {{ !empty($assigned_permissions[$module->id]['can_delete'] ?? null) ? 'checked' : '' }}
        >
    </td>

    {{-- Print --}}
    <td class="text-center">
        <input type="checkbox"
            name="perm[{{ $module->id }}][can_print]"
            class="perm_cb perm_print role_{{ $role->id }}_print"
            onclick="event.stopPropagation()"
            {{ !empty($assigned_permissions[$module->id]['can_print'] ?? null) ? 'checked' : '' }}
        >
    </td>

</tr>

{{-- Recursive children --}}
@if($module->children->isNotEmpty())
    <x-role_module_tree
        :modules="$module->children"
        :role="$role"
        :assigned_module_ids="$assigned_module_ids"
        :assigned_permissions="$assigned_permissions"
        :depth="$depth + 1"
    />
@endif

@endforeach