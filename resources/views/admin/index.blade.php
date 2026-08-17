@extends('layouts.app')

@section('title', 'Manajemen Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3 class="mb-0 fw-bold"><i class="fas fa-users-cog me-2"></i> Manajemen Admin</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
            <i class="fas fa-plus me-1"></i> Tambah Admin Baru
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Foto</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $index => $admin)
                    <tr>
                        <td class="ps-4 align-middle">{{ $index + 1 }}</td>
                        <td class="align-middle">
                            @if($admin->photo)
                                <img src="{{ asset('uploads/profiles/' . $admin->photo) }}" alt="Foto" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            @else
                                <i class="fas fa-user-circle fa-2x text-secondary"></i>
                            @endif
                        </td>
                        <td class="align-middle fw-bold">{{ $admin->name }}</td>
                        <td class="align-middle"><span class="badge bg-secondary">{{ $admin->username }}</span></td>
                        <td class="align-middle text-uppercase">{{ $admin->role }}</td>
                        <td class="text-center pe-4 align-middle">
                            <!-- Tombol Edit -->
                            <button type="button" class="btn btn-sm btn-warning me-1 text-white" 
                                data-bs-toggle="modal" data-bs-target="#editAdminModal{{ $admin->id }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <!-- Tombol Hapus -->
                            @if(session('user_id') == $admin->id)
                            <button type="button" class="btn btn-sm btn-danger" 
                                data-bs-toggle="modal" data-bs-target="#deleteAdminModal{{ $admin->id }}">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                            @else
                            <button type="button" class="btn btn-sm btn-secondary" disabled title="Anda hanya bisa menghapus akun Anda sendiri">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                            @endif
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editAdminModal{{ $admin->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="/admin/{{ $admin->id }}" method="POST" enctype="multipart/form-data" class="ajax-form">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-warning text-white">
                                        <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Admin</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Lengkap</label>
                                            <input type="text" name="name" class="form-control" value="{{ $admin->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Username</label>
                                            <input type="text" name="username" class="form-control" value="{{ $admin->username }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Password Baru (Opsional)</label>
                                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                                            <small class="text-muted">Isi hanya jika ingin mengganti password login.</small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Foto Profil (Opsional)</label>
                                            <input type="file" name="photo" class="form-control" accept="image/*">
                                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning text-white"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteAdminModal{{ $admin->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="/admin/{{ $admin->id }}" method="POST" class="ajax-form">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center py-4">
                                        <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                        <p class="fs-5">Apakah Anda yakin ingin menghapus admin dengan username <br><strong class="text-danger">"{{ $admin->username }}"</strong>?</p>
                                        <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i> Ya, Hapus Admin</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @if(count($admins) == 0)
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data admin.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/admin" method="POST" enctype="multipart/form-data" class="ajax-form">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> Tambah Admin Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username login" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required minlength="4">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Foto Profil (Opsional)</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
