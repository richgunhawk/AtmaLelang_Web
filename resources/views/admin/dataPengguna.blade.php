@extends('admin.dashboardAdmin')

@section('content')
<div class="table-responsive">
    <table class="table align-middle" >
        <thead>
        <tr>
            <th style="background: #f3f3ff" scope="col">No</th>
            <th style="background: #f3f3ff" scope="col">Id User</th>
            <th style="background: #f3f3ff" scope="col">Username</th>
            <th style="background: #f3f3ff" scope="col">Email</th>
            <th style="background: #f3f3ff" scope="col">No Telp</th>
            <th style="background: #f3f3ff" scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
            @forelse ($pengguna as $user)
            <tr>
                <td style="background: #f3f3ff">{{$user->id}}</td>
                <td style="background: #f3f3ff">{{$user->id}}</td>
                <td style="background: #f3f3ff">{{$user->username}}</td>
                <td style="background: #f3f3ff">{{$user->email}}</td>
                <td style="background: #f3f3ff">{{$user->no_telp}}</td>
                <td style="background: #f3f3ff">
                    {{-- <i class="fa-regular fa-trash-can" style="color: white; background:#7386d5; padding: .3rem; border-radius: .5rem; font-size:.8rem; cursor: pointer;" ></i> --}}
                    <!-- First Modal -->
                    <div class="modal fade" id="exampleModalToggle1" aria-hidden="true" aria-labelledby="exampleModalToggleLabel1" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalToggleLabel1">Hapus Data User</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Apakah anda yakin ingin menghapus User?
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-danger" data-bs-target="#exampleModalToggle1" data-bs-toggle="modal">Hapus</button>
                                    <button class="btn btn-primary" style="color: white; background:#7386d5;" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Button to Trigger First Modal -->
                    <button class="fa-regular fa-trash-can" style="color: white; background:#7386d5; padding: .3rem; border-radius: .5rem; font-size:.8rem; cursor: pointer;" data-bs-target="#exampleModalToggle1" data-bs-toggle="modal"></button>

                    <!-- Second Modal -->
                    <div class="modal fade" id="exampleModalToggle2" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalToggleLabel2">Data User</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Nama: {{$user->username}} <br>
                                    Email: {{$user->email}} <br>
                                    No telp: {{$user->no_telp}}
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-primary" style="color: white; background:#7386d5;" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Button to Trigger Second Modal -->
                    <button class="fa-solid fa-ellipsis" style="color: white; background:#7386d5; padding: .3rem; border-radius: .5rem; font-size:.8rem; cursor: pointer;" data-bs-target="#exampleModalToggle2" data-bs-toggle="modal"></button>

                </td>
            </tr>
            @empty
            <p>Data kosong</p>
                
            @endforelse
        
        </tbody>
    </table>
</div>
@endsection