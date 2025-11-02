<?php 
    include_once('../includes/config/db_connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Course - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="preloader"></div>
    <?php include_once('../includes/admin_header.php') ?>
    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-graduation-cap" aria-hidden="true"></i> Manage Course</h1>
                    <p class="subtitle">Add, update, or remove academic courses offered</p>
                                    </div>
                <button class="btn btn-primary view-document" style="margin-bottom: 15px;" data-toggle="modal" data-target="#addCourseModal">
                                    <i class="fa fa-plus"></i> Add Course
                                </button>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        List of Course
                    </div>
                    <div class="panel-body">
                        <div class="panel-responsive" id="course">
                            <div class="table-responsive">
                                <table id="courseTable" class="display responsive nowrap" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $query = "SELECT course_id, course_code, course_name FROM courses ORDER BY course_id ASC";
                                            $result = $conn->query($query);

                                            while($row = $result->fetch_assoc()){
                                                echo "<tr>";
                                                echo "<td>" . $row['course_id'] . "</td>";
                                                echo "<td>" . $row['course_code'] . "</td>";
                                                echo "<td>" . $row['course_name'] . "</td>";
                                                echo "<td>";
                                                echo "<div class='btn-group' role='group'>";
                                                echo "<button class='btn btn-success btn-sm action-btn approve-btn' data-id='" . $row['course_id'] . "'>
                                                        <i class='fa fa-pencil'></i> Edit
                                                    </button> ";
                                                echo "<button class='btn btn-danger btn-sm action-btn reject-btn' data-id='" . $row['course_id'] . "'>
                                                        <i class='fa fa-trash'></i> Delete
                                                    </button>";
                                                echo "</div>";
                                                echo "</td>";
                                                echo "</tr>";
                                            }
                                        ?>
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addCourseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form id="addCourseForm" action="action/add_course.php" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title">Add Course</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            style="position: absolute; right: 15px; top: 15px; background: none; border: none; font-size: 24px;">
                            &times;
                        </button>                </div>
                <div class="modal-body">
                <div class="form-group">
                    <label>Course Code</label>
                    <input type="text" name="course_code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Course Name</label>
                    <input type="text" name="course_name" class="form-control" required>
                </div>
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </div>
            </form>
        </div>
    </div>

    <!-- Edit Course Modal -->
    <div class="modal fade" id="editCourseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form id="editCourseForm" action="action/edit_course.php" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title">Edit Course</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            style="position: absolute; right: 15px; top: 15px; background: none; border: none; font-size: 24px;">
                            &times;
                        </button>                
                    </div>
                <div class="modal-body">
                <input type="hidden" name="course_id" id="edit_course_id">
                <div class="form-group">
                    <label>Course Code</label>
                    <input type="text" name="course_code" id="edit_course_code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Course Name</label>
                    <input type="text" name="course_name" id="edit_course_name" class="form-control" required>
                </div>
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-success">Update</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/script.js"></script>

    <script>
        $('#courseTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });

        $(document).on('click', '.approve-btn', function () {
            const row = $(this).closest('tr');
            const id = $(this).data('id');
            const code = row.find('td:nth-child(2)').text();
            const name = row.find('td:nth-child(3)').text();

            $('#edit_course_id').val(id);
            $('#edit_course_code').val(code);
            $('#edit_course_name').val(name);
            $('#editCourseModal').modal('show');
        });

        // Delete with confirmation
        $(document).on('click', '.reject-btn', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'You are about to delete this course!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `action/delete_course.php?id=${id}`;
                }
            });
        });
    </script>
</body>
</html>