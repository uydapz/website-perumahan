<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <x-checkValidate />
    <div class="row">
        <div class="col-md-4">
            <div class="card card-profile card-secondary">
                <div class="card-header" style="background-image: url('../assets/img/blogpost.jpg')">
                    <div class="profile-picture">
                        <div class="avatar avatar-xl">
                            <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="..."
                                class="avatar-img rounded-circle">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="user-profile text-center">
                        <div class="name">{{ auth()->user()->nama }}</div>
                        <div class="job">{{ auth()->user()->jabatan->jabatan }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card card-with-nav">
                <div class="card-header">
                    <div class="row row-nav-line">
                        <ul class="nav nav-tabs nav-line nav-color-secondary" role="tablist">
                            <li class="nav-item"> <a class="nav-link active show" data-toggle="tab" href="#home"
                                    role="tab" aria-selected="true">Timeline</a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile" role="tab"
                                    aria-selected="false">Profile</a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#settings" role="tab"
                                    aria-selected="false">Settings</a> </li>
                        </ul>
                    </div>
                </div>
                <form action="/update/profile/{{ auth()->user()->id }}" enctype="multipart/form-data" method="POST">
                    @method('PATCH')
                    @csrf
                    <div class="card-body">
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group form-group-default">
                                    <label>Nik</label>
                                    <input type="number" class="form-control" name="nik" placeholder="Name"
                                        value="{{ old('nik', auth()->user()->nik) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-group-default">
                                    <label>Nama</label>
                                    <input type="text" class="form-control" name="nama" placeholder="Name"
                                        value="{{ old('nama', auth()->user()->nama) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-group-default">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="Name"
                                        value="{{ old('email', auth()->user()->email) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-group-default">
                                    <label>Telepon</label>
                                    <input type="number" class="form-control" name="telepon" placeholder="Name"
                                        value="{{ old('telepon', auth()->user()->telepon) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-group-default">
                                    <label>Username</label>
                                    <input type="text" class="form-control" name="username" placeholder="Name"
                                        value="{{ old('username', auth()->user()->username) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="badge bg-success show-pass"
                                    style="border-radius: 4px !important; border:none;">Ubah
                                    Password</button>
                                <button type="button" class="badge bg-warning show-profile"
                                    style="border-radius: 4px !important; border:none;">Ubah
                                    Profile</button>
                            </div>
                            <div class="col-md-12 m-3">
                                <div class="form-group profile-show" style="display: none;">
                                    <button type="button" class="close" data-target=".profile-show"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            @if (auth()->user()->foto)
                                                <img src="{{ asset('storage/' . auth()->user()->foto) }}"
                                                    class="img-edit-preview img-fluid mb-3 col-sm-5 d-block">
                                            @else
                                                <img class="img-edit-preview img-fluid mb-3 col-sm-5">
                                            @endif
                                        </div>
                                        <input class="form-control" type="file" id="foto-edit" name="foto"
                                            onchange="previewEditImage()">
                                        <img class="img-preview img-fluid mb-3 col-sm-5">
                                        {{-- DELETE OLD IMAGE INPUT --}}
                                        <input type="hidden" name="oldImage" value="{{ auth()->user()->foto }}">
                                    </div>
                                </div>
                                <div class="form-group form-group-default pass-show" style="display: none;">
                                    <button type="button" class="close" data-target=".pass-show"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="password" placeholder="***"
                                        value="">
                                </div>
                            </div>



                        </div>

                        <div class="text-right mt-3 mb-3">
                            <button class="btn btn-success" type="submit">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        function previewEditImage() {
            const image = document.querySelector('#foto-edit');
            const imgPreview = document.querySelector('.img-edit-preview');

            imgPreview.style.display = 'block';

            const ofReader = new FileReader();
            ofReader.readAsDataURL(image.files[0]);

            ofReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }

        $(document).ready(function() {
            $('.show-pass').click(function() {
                $('.pass-show').show();
            });

            $('.show-profile').click(function() {
                $('.profile-show').show();
            });


            $('.close').click(function() {
                var targetClass = $(this).data('target');
                $(targetClass).hide();
            });
        });
    </script>
    <x-Alert />
</x-DashboardLayout>
