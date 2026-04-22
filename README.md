Creating a package for this is an excellent idea for your future projects in Burkina Faso or elsewhere. It follows the "DRY" (Don't Repeat Yourself) principle and makes your professional stack much cleaner.

Here is a comprehensive `README.md` in English, designed for a GitHub repository or a private Composer package.

---

# Laravel AJAX DataTable Manager

A lightweight, robust, and framework-agnostic (no Alpine.js, no jQuery required) solution to handle server-side filtering, sorting, and pagination in Laravel applications.

## 🚀 Features

- **Zero-Footprint Personalization**: Designed to be reusable across any model.
- **Pure JavaScript**: No heavy dependencies. Works with standard Bootstrap/Tailwind.
- **Smart Filtering**: Supports ranges (dates/numbers), multi-select, relations, and custom callbacks.
- **Safe Execution**: Integrated `try/catch` on both PHP and JS sides to prevent UI crashes.
- **Export Ready**: Built-in support for PDF (DomPDF) and Excel (Laravel Excel).
- **Intelligent Reset**: Declarative field resetting using `data-reset` attributes.

---

## 📦 Installation

1. **Publish the Assets**:
   Place `DataTable.php` in your `app/Services` folder and `datatable-manager.js` in your `public/js` folder.

2. **Backend Dependencies**:
   Ensure you have the following installed if you plan to use exports:
   ```bash
   composer require maatwebsite/excel barryvdh/laravel-dompdf
   ```

---

## 🛠 Usage

### 1. Controller Setup

```php
use App\Services\DataTable\DataTable;

public function index(Request $request)
    {
        // On ajoute with('roles') pour la performance (évite le N+1)
        return DataTable::make(User::query()->with('roles'), $request)
            ->searchable(['username', 'email'])
            ->filters([
                'status'      => ['type' => 'single'],
                'roles'       => [
                    'type' => 'relation',
                    'relation' => 'roles',
                    'column' => 'id'
                ],
                'date_start' => [
                    'type'      => 'range',
                    'column'    => 'created_at',
                    'is_date'   => true, // Important pour le format Date SQL
                    'start_key' => 'date_start',
                    'end_key'   => 'date_end'
                ],
                // AJOUT DES FILTRES SPÉCIAUX
                'no_role'     => [
                    'type' => 'no_relation',
                    'relation' => 'roles'
                ],
                'multi_roles' => [
                    'type' => 'has_count',
                    'relation' => 'roles',
                    'operator' => '>',
                    'count' => 1
                ],
            ])
            ->views('admin.users.partials.table')
            ->export('exports.users-pdf')
            ->paginate(25)
            ->render('admin.users.index', [
                'roles' => Role::all(),
                'total_active' => User::where('status', 'active')->count(),
                'page_title' => 'Gestion des utilisateurs'
            ]);
    }
```

### 2. Frontend Setup (Blade)

Wrap your table in a container and add the `.dt-filter` class to your inputs.

```html
 <div class="row g-2 align-items-center mb-3">
        <div class="col">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-toggle="dropdown">
                        <i class="bi bi-download"></i> Exporter
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header text-muted">Page actuelle</h6>
                        <button type="button" class="dropdown-item" data-export="pdf" data-scope="current">PDF</button>
                        <button type="button" class="dropdown-item" data-export="excel" data-scope="current">Excel</button>
                        <div class="dropdown-divider"></div>
                        <h6 class="dropdown-header text-muted">Tout filtré</h6>
                        <button type="button" class="dropdown-item" data-export="pdf" data-scope="all">PDF</button>
                        <button type="button" class="dropdown-item" data-export="excel" data-scope="all">Excel</button>
                    </div>
                </div>

                <select class="form-control form-select-sm w-auto dt-filter" name="table_length">
                    <option value="5">5</option>
                    <option value="25" selected>25</option>
                    <option value="50">50</option>
                </select>
                <select class="form-control form-select-sm w-auto dt-filter" name="status">
                    <option value="">Tous les statuts</option>
                    <option value="active">Actif</option>
                    <option value="inactive">Inactif</option>
                </select>

                <div class="d-flex align-items-center gap-2 border-start ps-2">
                    <input type="date" name="date_start" id="date_start" class="form-control form-control-sm dt-filter">
                    <input type="date" name="date_end" id="date_end" class="form-control form-control-sm dt-filter">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-reset="#date_start, #date_end">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </div>

                <div class="d-flex align-items-center gap-2 border-start ps-2">
                    <select name="roles[]" id="filter-roles" class="form-control form-control-sm w-auto dt-filter" multiple size="1">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-reset="#filter-roles">
                        <i class="bi bi-person-badge"></i>
                    </button>
                </div>

                <div class="d-flex align-items-center gap-3 border-start ps-3">
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input dt-filter" type="checkbox" name="no_role" id="filter-no-role" value="1">
                        <label class="form-check-label small fw-bold" for="filter-no-role">Sans rôle</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input dt-filter" type="checkbox" name="multi_roles" id="filter-multi-roles" value="1">
                        <label class="form-check-label small fw-bold" for="filter-multi-roles">Multi-rôles</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-auto">
            <input type="text" class="form-control form-control-sm dt-filter" name="search" placeholder="Rechercher...">
        </div>
    </div>

    <div id="table-container">
        {!! $table !!}
    </div>

@vite(['resources/js/datatable-manager.js'])
<script>
    new DataTableManager({
        url: "{{ route('admin.users.index') }}",
        container: '#table-container'
    });
</script>
```


```html

<table class="table table-hover">
    <thead>
    <tr>
        <th class="sortable" data-field="id">#</th>
        <th class="sortable" data-field="username">Username</th>
        <th class="sortable" data-field="email">Email</th>
        <th class="sortable" data-field="created_at">Date</th>
        <th>Role</th>
    </tr>
</thead>
    <tbody>
        @forelse ($data as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    {{ $user->created_at }}
                </td>
                <td>
                    @if ($user->roles->isNotEmpty())
                        @foreach ($user->getRoleNames() as $roleName)
                            <span class="badge bg-light text-dark border">{{ $roleName }}</span>
                        @endforeach
                    @else
                        <span class="text-muted small">Aucun rôle</span>
                    @endif  
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center py-4">Aucun utilisateur trouvé.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@include('components.pagination', ['data' => $data])
```

```html

@if($data instanceof \Illuminate\Pagination\LengthAwarePaginator || $data instanceof \Illuminate\Pagination\Paginator)
    <div class="mt-3 d-flex justify-content-between align-items-center">

        <div class="text-muted small">
            Affichage de {{ $data->firstItem() }} à {{ $data->lastItem() }}
            sur {{ $data->total() }} éléments
        </div>

        {{-- Pagination avec AJAX --}}
        <nav>
            <ul class="pagination pagination-sm mb-0">

                {{-- Previous --}}
                <li class="page-item {{ $data->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link ajax-page" href="#" data-url="{{ $data->previousPageUrl() }}">«</a>
                </li>

                {{-- Pages --}}
                @for ($i = 1; $i <= $data->lastPage(); $i++)
                    <li class="page-item {{ $data->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link ajax-page" href="#" data-url="{{ $data->url($i) }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                {{-- Next --}}
                <li class="page-item {{ !$data->hasMorePages() ? 'disabled' : '' }}">
                    <a class="page-link ajax-page" href="#" data-url="{{ $data->nextPageUrl() }}">»</a>
                </li>
            </ul>
        </nav>
    </div>
@endif
```
---

## ⚙️ Configuration Options

### PHP API
| Method | Description |
| :--- | :--- |
| `columns(array)` | Define columns to be passed to the view. |
| `searchable(array)` | Database columns to check during global search. |
| `filters(array)` | Define filter logic (single, range, relation, multi, callback). |
| `export(string)` | The Blade view used for PDF/Excel generation. |
| `paginate(int)` | Default items per page. |

### JavaScript API
| Option | Default | Description |
| :--- | :--- | :--- |
| `url` | (Required) | The endpoint for the AJAX request. |
| `container` | `#table-container` | The DOM element to refresh. |
| `defaultSort` | `id` | Default column to sort by. |

---

## 🛡 Robustness & Error Handling

- **PHP**: If a filter fails (e.g., column name typo), the service logs the error to `laravel.log` and silently reverts to the original query to keep the page functional.
- **JS**: The manager uses `.finally()` blocks to ensure the UI remains interactive even if the network fails. It also checks for the existence of the container before attempting any DOM manipulation.

---

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.