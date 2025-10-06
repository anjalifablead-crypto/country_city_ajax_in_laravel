<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel 10 Ajax CRUD with Country & City</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- jQuery + Plugins -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Ajax CRUD (Laravel 10 + Bootstrap + DataTable)</h4>
                <button class="btn btn-primary" id="addUserBtn">
                    <i class="fa fa-plus"></i> Add User
                </button>
            </div>

            <div class="card-body">
                <div id="message" class="alert alert-success d-none"></div>

                <table id="userTable" class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Country</th>
                            <th>City</th>
                            <th>Gender</th>
                            <th>Photo</th>
                            <th width="120px">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- ✅ Modal Form -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="userForm" enctype="multipart/form-data" class="modal-content needs-validation" novalidate>
                @csrf
                <input type="hidden" name="id" id="id">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add / Edit User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="uname" id="uname" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" id="address" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <select name="country" id="country_id" class="form-select" required>
                                <option value="">Select Country</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <select name="city" id="city_id" class="form-select" required>
                                <option value="">Select City</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select" required>
                                <option value="">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Photo</label>
                            <input type="file" name="image" id="photo" class="form-control">
                            <img id="preview" src="" width="80" class="mt-2 d-none border rounded">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ✅ Script -->
    <script>
        $(document).ready(function() {


            // ✅ Load countries
            $.get('/countries', function(data) {
                $('#country_id').append(data.map(c => `<option value="${c.id}">${c.name}</option>`));
            });

            // ✅ Load cities dynamically
            $('#country_id').on('change', function() {
                let country_id = $(this).val();
                $('#city_id').html('<option value="">Select City</option>');
                if (country_id) {
                    $.get(`/cities/${country_id}`, function(data) {
                        $('#city_id').append(data.map(city => `<option value="${city.id}">${city.name}</option>`));
                    });
                }
            });

            // ✅ Open Modal for Add
            $('#addUserBtn').click(function() {
                $('#userForm')[0].reset();
                $('#id').val('');
                $('#preview').addClass('d-none');
                $('#userModal').modal('show');
            });

            // ✅ Image preview
            $('#photo').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => $('#preview').attr('src', e.target.result).removeClass('d-none');
                    reader.readAsDataURL(file);
                }
            });

            // ✅ Submit form via AJAX
            $('#userForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                $.ajax({
                    url: "/users/store",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        $('#userModal').modal('hide');
                        table.ajax.reload();
                        $('#message').removeClass('d-none').text(res.message);
                        setTimeout(() => $('#message').addClass('d-none'), 3000);
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                    }
                });
            });

            // ✅ Edit user
            $(document).on('click', '.editBtn', function() {
                let id = $(this).data('id');
                $.get(`/users/${id}`, function(res) {
                    $('#id').val(res.id);
                    $('#uname').val(res.uname);
                    $('#email').val(res.email);
                    $('#address').val(res.address);
                    $('#gender').val(res.gender);
                    $('#country_id').val(res.country_id).trigger('change');
                    setTimeout(() => $('#city_id').val(res.city_id), 300);
                    if (res.photo) $('#preview').attr('src', '/storage/' + res.photo).removeClass('d-none');
                    $('#userModal').modal('show');
                });
            });

            // ✅ Delete user
            $(document).on('click', '.deleteBtn', function() {
                if (!confirm('Are you sure to delete this record?')) return;
                let id = $(this).data('id');
                $.ajax({
                    url: `/users/${id}`,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        table.ajax.reload();
                        $('#message').removeClass('d-none').text(res.message);
                        setTimeout(() => $('#message').addClass('d-none'), 3000);
                    }
                });
            });

        });
    </script>
</body>

</html>