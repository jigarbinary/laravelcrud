<!DOCTYPE html>
<html>
<head>
    <title>Laravel CRUD with AJAX</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="container mt-4 text-center">

    <h2>My Laravel AJAX CRUD !</h2>
    <hr>
    <!-- Navigation -->
    <nav>
        <a href="javascript:void(0)" id="addCategoryLink">Add Category</a> |
        <a href="javascript:void(0)" id="listCategoryLink">Category List</a> 
    </nav>
    <hr>

    <!-- ADD CATEGORY SECTION -->
    <div id="addCategorySection" style="display:none;">
        <h3>Add Category</h3>
        <form id="addCategoryForm">
    @csrf
    <input type="hidden" name="id" id="cat_id">

    <div class="mb-3">
        <input type="text" name="name" id="category_name" placeholder="Category Name" class="form-control">
    </div>

    <div class="mb-3">
        <select name="status" id="category_status" class="form-control">
            <option value="1" selected>Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success" id="saveCatBtn">Save Category</button>
</form>

    </div>

<div id="listCategorySection" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Category List</h3>
            <a name="add" id="addCatBtn" class="btn btn-primary" href="#" role="button">Add Category</a>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody id="categoryTable">
                @foreach($categories as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td>{{ $cat->name }}</td>
                        <td>{{ $cat->status ? 'Active' : 'Inactive' }}</td>

                        <td>
                            <button class="btn btn-warning btn-sm editCatBtn" data-id="{{ $cat->id }}">Edit</button>
                            <button class="btn btn-danger btn-sm deleteCatBtn" data-id="{{ $cat->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

<script>
    $(function(){
    // Show Add Category
    $("#addCategoryLink").click(function(){
        $("#addCategorySection").show();
        $("#homeSection, #listSection, #addSection, #listCategorySection").hide();
        $("#addCategoryForm")[0].reset();
        $("#cat_id").val('');
        $("#saveCatBtn").text("Save Category");
    });

    // Show Category List
    $("#listCategoryLink").click(function(){
        $("#listCategorySection").show();
        $("#homeSection, #listSection, #addSection, #addCategorySection").hide();
        loadCategories();
    });

     // Add button inside Category List
    $("#addCatBtn").click(function(){
        $("#addCategorySection").show();
        $("#listCategorySection").hide();
    });

function loadCategories(){
    $.get("{{ route('categories.index') }}", function(data){
        let rows = "";
        let options = `<option value="">Select Category</option>`;

        data.forEach(cat => {
            rows += `
                <tr>
                  <td>${cat.id}</td>
                  <td>${cat.name}</td>
                  <td>
                            ${cat.status == 1 
                                ? '<span class="badge bg-success">Active</span>' 
                                : '<span class="badge bg-danger">Inactive</span>'}
                  </td>
                  <td>
                      <button class="btn btn-warning btn-sm editCatBtn" data-id="${cat.id}">Edit</button>
                      <button class="btn btn-danger btn-sm deleteCatBtn" data-id="${cat.id}">Delete</button>
                  </td>
                </tr>`;

            // build category dropdown options
            options += `<option value="${cat.id}">${cat.name}</option>`;
        });

        // Update category table
        $("#categoryTable").html(rows);

        // Update category dropdown in Product Form
        $("#category_id").html(options);
    });
}


    // ---------------- AJAX FORMS ----------------
    // Product form submit (already present)

    // Category form submit
$("#addCategoryForm").on("submit", function(e){
    e.preventDefault();

    var formData = $(this).serialize();  // or $("#addCategoryForm").serialize()
    console.log(formData);

    let id = $("#cat_id").val();
    let url = id ? "/categories/" + id : "/categories";
    let method = id ? "PUT" : "POST";

    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(){
            alert(id ? "Category Updated!" : "Category Added!");
            $("#addCategoryForm")[0].reset();
            loadCategories();
            $("#listCategoryLink").click();
        },
        error: function(xhr){
            console.log(xhr.responseText); // 👈 log Laravel error
        }
    });
});



    // Edit Category
    $(document).on("click", ".editCatBtn", function(){
        let id = $(this).data("id");
        $.get("/categories/" + id, function(cat){
            $("#cat_id").val(cat.id);
            $("#category_name").val(cat.name);
            $("#addCategorySection").show();
            $("#listCategorySection, #homeSection, #addSection, #listSection").hide();
            $("#saveCatBtn").text("Update Category");
        });
    });

    // Delete Category
    $(document).on("click", ".deleteCatBtn", function(){
        if(confirm("Are you sure?")){
            let id = $(this).data("id");
            $.ajax({
                url: "/categories/" + id,
                method: "POST",
                data: {_method:"DELETE", _token:"{{ csrf_token() }}"},
                success: function(){
                    alert("Category Deleted!");
                    loadCategories();
                }
            });
        }
    });

});
</script>
</body>
</html>