<div>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>
                            <i class="fas fa-list mr-2"></i>
                            {{-- @yield('title') --}}
                            {{ $title }}
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="#">
                                    <i class="fas fa-home mr-1"></i>
                                    Dashbaord
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                <i class="fas fa-kategori mr-1"></i>
                                {{-- @yield('title') --}}
                                {{ $title }}
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card">
                <div class="card-header">
                    <div class=" d-flex justify-content-between">
                        <div>
                            <button wire:click="create" class="btn btn-sm btn-primary" data-toggle="modal"
                                data-target="#createModal">
                                <i class="fas fa-plus mr-1"></i>
                                Tambah Data
                            </button>
                        </div>

                        <div class="btn-group dropleft">
                            <button type="button" class="btn btn-sm btn-dark dropdown-toggle" data-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fas fa-print mr-1"></i>
                                Cetak
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-file-excel text-success mr-2"></i>Excel
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-file-pdf text-danger mr-2"></i>PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="mb-4 d-flex justify-content-between">
                        <div class=" col-3">
                            <select wire:model.live="paginate" class="form-control">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <input wire:model.live="search" type="text" class="form-control" placeholder="Pencarian">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>

                                    <th>
                                        <i class="fas fa-cog">
                                        </i>
                                    </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($kategori as $item)
                                    <tr>
                                        {{-- <td>{{ $loop->iteration }}</td> --}}
                                        <td>{{ ($kategori->currentPage() - 1) * $kategori->perPage() + $loop->iteration }}
                                        </td>

                                        <td>{{ $item->nama_kategori }}</td>

                                        <td>
                                            <button wire:click="edit({{ $item->id }})" class="btn btn-dark btn-sm"
                                                data-toggle="modal" data-target="#editModal">
                                                <i class="fas fa-edit mr-1"></i>
                                            </button>

                                            <button wire:click="confirm({{ $item->id }})"
                                                class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#deletModal">
                                                <i class="fas fa-trash mr-1"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $kategori->links() }}
                    </div>
                </div>
            </div>


        </section>
        {{-- ini create modal --}}
        @include('livewire.superadmin.kategori.create')

        {{-- Close Create Modal --}}
        @script
            <script>
                $wire.on('closeCreateModal', () => {
                    $('#createModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data kategori berhasil ditambahkan.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>
        @endscript

        {{-- ini Edit modal --}}
        @include('livewire.superadmin.kategori.edit')


        {{-- Close Edit Modal --}}
        @script
            <script>
                $wire.on('closeEditModal', () => {
                    $('#editModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data kategori berhasil diubah.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>
        @endscript


        @include('livewire.superadmin.kategori.delete')


        @script
            <script>
                $wire.on('closeDeleteModal', () => {
                    $('#deletModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data kategori berhasil Di Hapus.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
            </script>
        @endscript

    </div>
</div>
