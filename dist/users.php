<?php
require '../connect.php';
$sql = "SELECT * FROM nr2s";
$result = $con->query($sql);
?>

<!--begin::App Content Header-->
<div class="app-content-header">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">User List</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">User List</li>
        </ol>
      </div>
    </div>
    <!--end::Row-->
  </div>
  <!--end::Container-->
</div>
<!--end::App Content Header-->
<!--begin::App Content-->
<div class="app-content">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
      <div class="col-md-12">
        <div class="card mb-4">
          <div class="card-header bg-primary text-white">
            <h3 class="card-title">User 👨</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <a href="index.php?page=add_user" class="btn btn-success mb-4"> ➕ Add User</a>
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>Username ✒</th>
                  <th>Fullname ✒</th>
                  <th style="width:100px">Phone 📞</th>
                  <th>Email 📧</th>
                  <th>User Image 🖼</th>
                  <th>Action 🛠</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                while ($row = mysqli_fetch_array($result)) {
                ?>
                  <tr class="align-middle">
                    <td><?php echo $i ?></td>
                    <td><?php echo $row['username'] ?></td>
                    <td><?php echo $row['fullname'] ?></td>
                    <td><?php echo $row['phone'] ?></td>
                    <td><?php echo $row['email'] ?></td>
                    <td><img src="assets/user_img/<?php echo $row['image'] ?>" width="100"></td>
                    <td>
                      <a href="index.php?page=edit_user&username=<?php echo $row['username'] ?>" class="btn btn-warning">
                        <i class="bi bi-pencil-square">Edit</i>
                      </a>

                      <a href="index.php?page=del_user&username=<?php echo $row['username'] ?>" class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to delete this User ❓');">
                        <i class="bi bi-trash">Delete</i>
                      </a>
                    </td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
                <tr>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!--end::Row-->
  </div>
  <!--end::Container-->
</div>
<!--end::App Content-->
