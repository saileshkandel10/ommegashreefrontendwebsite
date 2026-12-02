@php
$title = $title ?? 'Items';
$routePrefix = $routePrefix ?? 'items';
$columns = $columns ?? [];
$actions = $actions ?? ['edit', 'delete'];
$emptyMessage = $emptyMessage ?? 'No items found.';
@endphp

<x-admin.layout.app :pageTitle="$title">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">{{ $title }}</h1>
            <p class="admin-page-subtitle">Manage {{ strtolower($title) }}</p>
        </div>
        <a href="{{ route('admin.'.$routePrefix.'.create') }}" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add New
        </a>
    </div>

    <div class="admin-toolbar">
        <div class="search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="searchInput" placeholder="Search...">
        </div>
    </div>

    <div class="admin-table-wrap">
        @if($items->isEmpty())
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6v6H9z"/></svg>
                <h3>{{ $emptyMessage }}</h3>
                <p style="margin-top:8px; font-size:14px;">Get started by creating your first item.</p>
                <a href="{{ route('admin.'.$routePrefix.'.create') }}" class="btn btn-primary" style="margin-top:16px; display:inline-flex;">Add New</a>
            </div>
        @else
            <table class="admin-table" id="dataTable">
                <thead>
                    <tr>
                        @foreach($columns as $col)
                            <th style="width: {{ $col['width'] ?? 'auto' }}">{{ $col['label'] }}</th>
                        @endforeach
                        <th style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr data-id="{{ $item->id }}">
                            @foreach($columns as $col)
                                <td>
                                    @if(isset($col['render']))
                                        {{ $col['render']($item) }}
                                    @elseif(isset($col['field']))
                                        @php
                                            $value = data_get($item, $col['field']);
                                            $display = $value instanceof \Illuminate\Support\Carbon ? $value->format('M d, Y') : ($value ?? '—');
                                        @endphp
                                        {{ Str::limit($display, $col['limit'] ?? 50) }}
                                    @else
                                        —
                                    @endif
                                </td>
                            @endforeach
                            <td>
                                <div class="actions">
                                    @if(in_array('view', $actions))
                                        <a href="{{ route('admin.'.$routePrefix.'.show', $item) }}" class="btn-icon" title="View">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                    @endif
                                    @if(in_array('edit', $actions))
                                        <a href="{{ route('admin.'.$routePrefix.'.edit', $item) }}" class="btn-icon" title="Edit">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                    @endif
                                    @if(in_array('delete', $actions))
                                        <form action="{{ route('admin.'.$routePrefix.'.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon delete" title="Delete">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            {{ $items->links() }}
        @endif
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('dataTable');
        if (searchInput && table) {
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(term) ? '' : 'none';
                });
            });
        }
    });
    </script>
</x-admin.layout.app>