<div class="container">
    <div class="pagetitle">
        <a type="button" class="btn btn-primary" style="float: right"
            href="javascript:ajaxPopup('{{ url('/create') }}')">
            <i class="bi bi-plus-circle"></i> Add New
        </a>
        <h2>Customers List</h2>
        <hr />
    </div>
    <form method="get" id="search_form" action="{{ url('/') }}">
        <div class="row pb-3">
            <div class="col-md-10">
                <div class="row justify-content-start">
                    <div class="col-lg-3 col-sm-6">
                        <label class="form-label mb-0">Name</label>
                        <input type="text" class="form-control" id="search" name="search"
                            value="{{ session('search') }}" placeholder="Search..." />
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <label class="form-label mb-0">Gender</label>
                        <select class="form-select" id="gender" name="gender">
                            <option value="0" {{ session('gender') == 0 ? 'selected' : '' }}>ALL</option>
                            <option value="2" {{ session('gender') == 2 ? 'selected' : '' }}>Male</option>
                            <option value="1" {{ session('gender') == 1 ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-2 align-self-end">
                <button type="submit" class="btn btn-secondary pt-1" style="float: right">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </form>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th width="60px" class="text-center">No</th>
                <th width="150px" class="text-center">Photo</th>
                <th style="cursor: pointer"
                    onclick="ajaxLoad('{{ url('/?field=name&order=' . (session('order') == 'asc' ? 'desc' : 'asc')) }}')">
                    Name
                    <i
                        class="text-secondary {{ session('field') == 'name'
                            ? (session('order') == 'desc'
                                ? 'bi bi-sort-alpha-down-alt'
                                : 'bi bi-sort-alpha-down')
                            : 'bi bi-arrow-down-up' }}"></i>
                </th>
                <th style="cursor: pointer"
                    onclick="ajaxLoad('{{ url('/?field=gender&order=' . (session('order') == 'asc' ? 'desc' : 'asc')) }}')">
                    Gender
                    <i
                        class="text-secondary {{ session('field') == 'gender'
                            ? (session('order') == 'desc'
                                ? 'bi bi-sort-alpha-down-alt'
                                : 'bi bi-sort-alpha-down')
                            : 'bi bi-arrow-down-up' }}"></i>
                </th>
                <th style="cursor: pointer"
                    onclick="ajaxLoad('{{ url('/?field=email&order=' . (session('order') == 'asc' ? 'desc' : 'asc')) }}')">
                    Email
                    <i
                        class="text-secondary {{ session('field') == 'email'
                            ? (session('order') == 'desc'
                                ? 'bi bi-sort-alpha-down-alt'
                                : 'bi bi-sort-alpha-down')
                            : 'bi bi-arrow-down-up' }}"></i>
                </th>
                <th style="cursor: pointer"
                    onclick="ajaxLoad('{{ url('/?field=created_at&order=' . (session('order') == 'asc' ? 'desc' : 'asc')) }}')">
                    Created at
                    <i
                        class="text-secondary {{ session('field') == 'created_at'
                            ? (session('order') == 'desc'
                                ? 'bi bi-sort-alpha-down-alt'
                                : 'bi bi-sort-alpha-down')
                            : 'bi bi-arrow-down-up' }}"></i>
                </th>
                <th width="150px" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customers as $index => $value)
                <tr>
                    <th style="vertical-align: middle;text-align: center">
                        {{ $customers->perPage() * ($customers->currentPage() - 1) + ($index + 1) }}
                    </th>
                    <td class="text-center py-2"><img style="width: 60px;height: 60px;"
                            src="{{ url($value->image ? './storage/' . $value->image : './default.png') }}" />
                    </td>
                    <td style="vertical-align: middle">{{ $value->name }}</td>
                    <td style="vertical-align: middle">{{ $value->gender == 2 ? 'Male' : 'Female' }}</td>
                    <td style="vertical-align: middle">{{ $value->email }}</td>
                    <td style="vertical-align: middle">{{ date('d/m/Y H:i:s', strtotime($value->created_at)) }}</td>
                    <td style="vertical-align: middle;text-align: center;">
                        <i class="bi bi-trash3-fill text-danger" role="button" data-record-id="{{ $value->id }}"
                            title="Delete" data-bs-toggle="modal" data-bs-target="#confirm-delete"></i>
                        <a title="Edit"
                            href="javascript:ajaxPopup('{{ url('/edit/' . $value->id) }}',true)">
                            <i class="bi bi-pencil-square text-success ps-3" role="button"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <nav>
        <ul class="pagination justify-content-end">
            {{ $customers->links() }}
        </ul>
    </nav>
</div>