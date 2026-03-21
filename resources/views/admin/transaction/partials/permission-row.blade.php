{{-- resources/views/admin/transaction/partials/permission-row.blade.php --}}

@php
    $padding = $level ?? 0;
    $modId = $module->id;
    $checked = in_array($modId, $assigned);
    $perm = $perms->get($modId);
@endphp

<tr>
    <td style="padding-left: {{ $padding * 30 }}px">
        <label>
            <input type="checkbox" name="modules[]" value="{{ $modId}}"
                   class="module-check" {{ $checked ? 'checked' : '' }}>
            <strong>{{ $module->name }}</strong>
        </label>
    </td>
    <td class="text-center">
        <input type="checkbox" name="can_create[{{ $modId }}]" {{ $checked && $perm?->can_create ? 'checked' : '' }}>
    </td>
    <td class="text-center">
        <input type="checkbox" name="can_edit[{{ $modId }}]" {{ $checked && $perm?->can_edit ? 'checked' : '' }}>
    </td>
    <td class="text-center">
        <input type="checkbox" name="can_delete[{{ $modId }}]" {{ $checked && $perm?->can_delete ? 'checked' : '' }}>
    </td>
    <td class="text-center">
        <input type="checkbox" name="can_print[{{ $modId }}]" {{ $checked && $perm?->can_print ? 'checked' : '' }}>
    </td>
</tr>

@foreach($module->children as $child)
    @include('admin.transaction.partials.permission-row', [
        'module' => $child,
        'level' => ($level ?? 0) + 1,
        'assigned' => $assigned,
        'perms' => $perms
    ])
@endforeach