<?php 
$pageTitle = "Teams Management";
include './includes/header.php';
?>
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h2>Teams Management</h2>
    </div>
    <div class="card-body">
        <form method="post" class="row g-3 mb-4">
            <div class="col-md-6"> <input type="text" class="form-control" name="class_name" placeholder="Class Name"
                    required> </div>
            <div class="col-md-6"> <button type="submit" name="add_team" class="btn btnsuccess">Add Team</button> </div>
        </form>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Points</th>
                    <th>Goals For</th>
                    <th>Goals Against</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Class A1</td>
                    <td>6</td>
                    <td>8</td>
                    <td>3</td>
                    <td> <a href="" class="btn btn-sm btn-warning">Edit</a> <a href=""
                            class="btn btn-sm btn-danger">Delete</a> </td>
                </tr>
                <tr>
                    <td>Class B1</td>
                    <td>4</td>
                    <td>5</td>
                    <td>4</td>
                    <td> <a href="" class="btn btn-sm btn-warning">Edit</a> <a href=""
                            class="btn btn-sm btn-danger">Delete</a> </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php include './includes/footer.php'?>