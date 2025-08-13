<?php
require '../connect.php';
$sql = "SELECT * FROM products"; // Assuming you have a products table
$result = $con->query($sql);
?>

<!--begin::App Content Header-->
<div class="app-content-header">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Products List</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Products List</li>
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
            <h3 class="card-title">Products List 📑</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <a href="index.php?page=add_pro" class="btn btn-success mb-4"> ➕ Add Products</a>
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 150px">Products ID ✒</th>
                  <th>Products Name</th>
                  <th style="width:200px">Products Price</th>
                  <th>Products Amount</th>
                  <th>Products Status</th>
                  <th>Products Image 🖼</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                while ($row = mysqli_fetch_array($result)) {
                ?>
                  <tr class="align-middle">
                    <td><?php echo $row['pro_id'] ?></td>
                    <td><?php echo $row['pro_name'] ?></td>
                    <td><?php echo $row['pro_price'] ?></td>
                    <td><?php echo $row['pro_amount'] ?></td>
                    <td><?php echo $row['pro_status'] ?></td>
                    <td><img src="assets/pro_img/<?php echo $row['image'] ?>" width="100"></td>
                    <td>
                      <td>
                      <a href="index.php?page=edit_pro&pro_id=<?php echo $row['pro_id']?>" class="btn btn-warning">
                        <i class="bi bi-pencil-square">Edit</i>
                      </a>

                      <a href="index.php?page=del_pro&pro_id=<?php echo $row['pro_id']?>" class="btn btn-danger"
                      onclick="return confirm('Are you sure you want to delete this Products ❓');">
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
