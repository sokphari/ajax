<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <div class="container mt-4 p-5 shadow">
        <table class="table table-hover text-center">
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#exampleModal">
                +Add Student
            </button>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'connection.php';
                $select = "SELECT * FROM tbl_student";
                $result = mysqli_query($conn, $select);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '
                        <tr>
                            <td>' . $row['id'] . '</td>
                            <td>' . $row['name'] . '</td>
                            <td>' . $row['gender'] . '</td>
                            <td>' . $row['address'] . '</td>
                            <td>' . $row['email'] . '</td>
                            <td>
                                <button class="btn btn-outline-danger btndelete">Delete</button>
                                <button class="btn btn-outline-warning btnedit">Edit</button>
                            </td>
                        </tr>
                    ';
                }
                ?>
            </tbody>
        </table>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="post" id="form">
                    <div class="modal-body">
                        <div class="mb-3">
                            <input type="hidden" id="id">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Name</label>
                            <input type="text" name="name" id="name" placeholder="Enter ur name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select">
                                <option value="" selected disabled>---Other---</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Address</label>
                            <input type="text" name="address" id="address" placeholder="Enter ur address" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Email</label>
                            <input type="email" name="email" id="email" placeholder="Enter ur email" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" name="btnSave" id="btnSave" data-bs-dismiss="modal" class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
<script>
    $(document).on("click", ".btnedit", function() {
        let row = $(this).closest('tr');

        let id = row.find('td:eq(0)').text();
        let name = row.find('td:eq(1)').text();
        let gender = row.find('td:eq(2)').text();
        let address = row.find('td:eq(3)').text();
        let email = row.find('td:eq(4)').text();

        // Fill modal
        $("#id").val(id);
        $("#name").val(name);
        $("#gender").val(gender);
        $("#address").val(address);
        $("#email").val(email);

        // Update modal title
        $("#exampleModalLabel").text("Edit Student");

        // Change button
        $("#btnSave").text("Update")
            .removeClass("btn-success")
            .addClass("btn-warning");

        // Show modal
        $("#exampleModal").modal("show");
    });

    $(document).ready(function() {
        $('#btnSave').click(function() {
            const name = $('#name').val();
            const gender = $('#gender').val();
            const email = $('#email').val();
            const address = $('#address').val();

            let id = $('#id').val();
            const formdata = new FormData()
            formdata.append('id', id);
            formdata.append('name', name)
            formdata.append('gender', gender)
            formdata.append('email', email)
            formdata.append('address', address)

            let url = id ? "update.php" : "insert.php" //if id empty -> insert ,
            $.ajax({
                url: 'insert.php',
                method: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (id) {
                        // ===== UPDATE EXISTING ROW =====
                        let row = $("td:contains('" + id + "')").closest('tr');
                        row.find('td:eq(1)').text(name);
                        row.find('td:eq(2)').text(gender);
                        row.find('td:eq(3)').text(address);
                        row.find('td:eq(4)').text(email);
                    } else {
                        // ===== INSERT NEW ROW =====
                        $('tbody').append(`
                        <tr>
                            <td>${response}</td>
                            <td>${name}</td>
                            <td>${gender}</td>
                            <td>${address}</td>
                            <td>${email}</td>
                            <td>
                                <button class="btn btn-outline-danger btndelete">Delete</button>
                                <button class="btn btn-outline-warning btnedit">Edit</button>
                            </td>
                        </tr>
                    `)
                    }

                    $('#form')[0].reset();
                }

            })
        })
    })


    $(document).on('click', '.btndelete', function() {
        let row = $(this).closest('tr')
        let id = row.find('td:first').text()
        $.ajax({
            url: 'delete.php',
            type: 'post',
            data: {
                id: id
            },
            success: function(res) {
                row.remove()

            }
        })
    })
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>