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
        <a href="javascript:void(0)" id="homeLink">Home</a> | 
        <a href="javascript:void(0)" id="addLink">Add Product</a> | 
        <a href="javascript:void(0)" id="listLink">Product List</a> |
        <!-- <a href="javascript:void(0)" id="addCategoryLink">Add Category</a> |
        <a href="javascript:void(0)" id="listCategoryLink">Category List</a>  -->

    </nav>
    <hr>

    <!-- Sections -->
    <div id="homeSection">
        <h3>Welcome to Home</h3>
        <p>Laravel AJAX CRUD example.</p>
    </div>

    <div id="addSection" style="display:none;">
        <h3>Add Product</h3>
        <form id="addProductForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="product_id">
            <div class="mb-3">
            <select name="category_id" id="category_id" class="form-control">
                <option value="">Select Category</option>
                @foreach(\App\Models\Category::where('status', 1)->get() as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            </div>
            <div class="mb-3"><input type="text" name="name" id="name" placeholder="Name" class="form-control"></div>
            <div class="mb-3"><input type="text" name="sku" id="sku" placeholder="SKU" class="form-control"></div>
            <div class="mb-3"><textarea name="description" id="description" placeholder="Description" class="form-control"></textarea></div>
            <div class="mb-3"><input type="number" name="price" id="price" placeholder="Price" class="form-control"></div>
            <div class="mb-3"><input type="file" name="image" id="image" class="form-control"></div>
            <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
        </form>
    </div>

    <div id="listSection" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Product List</h3>
        <a name="add" id="addbtn" class="btn btn-primary" href="#" role="button">Add</a>
    </div>
        <table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Name</th>
            <th>SKU</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="productTable">
        @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->category->name ?? 'No Category' }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->description }}</td>
                <td>{{ $product->price }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" width="50" height="50">
                    @else
                        No Image
                    @endif
                </td>
                <td>
        <button class="btn btn-warning btn-sm editBtn" data-id="{{ $product->id }}">Edit</button>
        <button class="btn btn-danger btn-sm deleteBtn" data-id="{{ $product->id }}">Delete</button>
        </td>

            </tr>
        @endforeach
    </tbody>
</table>
    </div>

<!-- ADD CATEGORY SECTION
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
    </div> -->


<script>
$(function(){
    // Show Home
    $("#homeLink").click(function(){
        $("#homeSection").show();
        $("#addSection, #listSection, #addCategorySection, #listCategorySection").hide();
    });

    // Show Add Product (reset form)
    $("#addLink").click(function(){
    $("#addSection").show();
    $("#homeSection, #listSection, #addCategorySection, #listCategorySection").hide();
    $("#addProductForm")[0].reset();
    $("#product_id").val('');
    $("#saveBtn").text("Save");

    // refresh categories for dropdown
    loadCategories();
});


    // Show Product List + Load via AJAX
    $("#listLink").click(function(){
        $("#listSection").show();
        $("#homeSection, #addSection, #listCategorySection, #addCategorySection").hide();
        loadProducts();
    });

    //add product by button
    $("#addbtn").click(function(){
        $("#addSection").show();
        $("#listSection, #listCategorySection, #addCategorySection").hide();
    });
    });

    // Show Add Category
    // $("#addCategoryLink").click(function(){
    //     $("#addCategorySection").show();
    //     $("#homeSection, #listSection, #addSection, #listCategorySection").hide();
    //     $("#addCategoryForm")[0].reset();
    //     $("#cat_id").val('');
    //     $("#saveCatBtn").text("Save Category");
    // });

    // // Show Category List
    // $("#listCategoryLink").click(function(){
    //     $("#listCategorySection").show();
    //     $("#homeSection, #listSection, #addSection, #addCategorySection").hide();
    //     loadCategories();
    // });

    //  // Add button inside Category List
    // $("#addCatBtn").click(function(){
    //     $("#addCategorySection").show();
    //     $("#listCategorySection").hide();
    // });



function loadProducts(){
  $.get("{{ route('products.index') }}", function(data){
    let rows = "";
    data.forEach(product => {
      rows += `
        <tr>
          <td>${product.id}</td>
          <td>${product.category ? product.category.name : 'No Category'}</td>
          <td>${product.name}</td>
          <td>${product.sku}</td>
          <td>${product.description}</td>
          <td>${product.price}</td>
          <td>${product.image ? `<img src="/storage/${product.image}" width="50">` : ''}</td>
          <td>
                <button class="btn btn-warning btn-sm editBtn" data-id="${product.id}">Edit</button>
                <button class="btn btn-danger btn-sm deleteBtn" data-id="${product.id}">Delete</button>
            </td>
        </tr>`;
    });
    $("#productTable").html(rows);
  });
}




// function loadCategories(){
//     $.get("{{ route('categories.index') }}", function(data){
//         let rows = "";
//         let options = `<option value="">Select Category</option>`;

//         data.forEach(cat => {
//             rows += `
//                 <tr>
//                   <td>${cat.id}</td>
//                   <td>${cat.name}</td>
//                   <td>
//                             ${cat.status == 1 
//                                 ? '<span class="badge bg-success">Active</span>' 
//                                 : '<span class="badge bg-danger">Inactive</span>'}
//                   </td>
//                   <td>
//                       <button class="btn btn-warning btn-sm editCatBtn" data-id="${cat.id}">Edit</button>
//                       <button class="btn btn-danger btn-sm deleteCatBtn" data-id="${cat.id}">Delete</button>
//                   </td>
//                 </tr>`;

//             // build category dropdown options
//             options += `<option value="${cat.id}">${cat.name}</option>`;
//         });

//         // Update category table
//         $("#categoryTable").html(rows);

//         // Update category dropdown in Product Form
//         $("#category_id").html(options);
//     });
// }


//     // ---------------- AJAX FORMS ----------------
//     // Product form submit (already present)

//     // Category form submit
//     // Category form submit
// $("#addCategoryForm").on("submit", function(e){
//     e.preventDefault();

//     var formData = $(this).serialize();  // or $("#addCategoryForm").serialize()
//     console.log(formData); // 👈 check in browser console

//     let id = $("#cat_id").val();
//     let url = id ? "/categories/" + id : "/categories";
//     let method = id ? "PUT" : "POST";

//     $.ajax({
//         url: url,
//         method: method,
//         data: formData,
//         success: function(){
//             alert(id ? "Category Updated!" : "Category Added!");
//             $("#addCategoryForm")[0].reset();
//             loadCategories();
//             $("#listCategoryLink").click();
//         },
//         error: function(xhr){
//             console.log(xhr.responseText); // 👈 log Laravel error
//         }
//     });
// });



//     // Edit Category
//     $(document).on("click", ".editCatBtn", function(){
//         let id = $(this).data("id");
//         $.get("/categories/" + id, function(cat){
//             $("#cat_id").val(cat.id);
//             $("#category_name").val(cat.name);
//             $("#addCategorySection").show();
//             $("#listCategorySection, #homeSection, #addSection, #listSection").hide();
//             $("#saveCatBtn").text("Update Category");
//         });
//     });

//     // Delete Category
//     $(document).on("click", ".deleteCatBtn", function(){
//         if(confirm("Are you sure?")){
//             let id = $(this).data("id");
//             $.ajax({
//                 url: "/categories/" + id,
//                 method: "POST",
//                 data: {_method:"DELETE", _token:"{{ csrf_token() }}"},
//                 success: function(){
//                     alert("Category Deleted!");
//                     loadCategories();
//                 }
//             });
//         }
//     });

// });

    


    // Submit Add/Edit Product Form via AJAX
    $("#addProductForm").submit(function(e){
        e.preventDefault();
        let id = $("#product_id").val();
        let formData = new FormData(this);

        let url = id ? "/products/" + id : "{{ route('products.store') }}";
        let method = id ? "POST" : "POST";
        if(id) formData.append("_method", "PUT");

        $.ajax({
            url: url,
            method: method,
            data: formData,
            contentType: false,
            processData: false,
            success: function(){
                alert(id ? "Product Updated!" : "Product Added!");
                $("#addProductForm")[0].reset();
                $("#listLink").click();
            },
            error: function(xhr){
        if(xhr.status === 422){
        let errors = xhr.responseJSON.errors;
        let msg = '';
        for(let field in errors){
            msg += errors[field].join(', ') + '\n';
        }
        alert(msg);
    }   else {
        alert('Server error: ' + xhr.responseJSON.error);
    }
}

        });
    });

    // Edit Product
$(document).on("click", ".editBtn", function(){
    let id = $(this).data("id");
    $.get("/products/" + id, function(product){
        $("#product_id").val(product.id);
        $("#name").val(product.name);
        $("#sku").val(product.sku);
        $("#description").val(product.description);
        $("#price").val(product.price);
        $("#category_id").val(product.category_id);
        $("#addSection").show();
        $("#listSection, #homeSection").hide();
        $("#saveBtn").text("Update");
    });
});


    // Delete Product
    $(document).on("click", ".deleteBtn", function(){
        if(confirm("Are you sure?")){
            let id = $(this).data("id");
            $.ajax({
                url: "/products/" + id,
                method: "POST",
                data: {_method:"DELETE", _token:"{{ csrf_token() }}"},
                success: function(){
                    alert("Product Deleted!");
                    loadProducts();
                }
            });
        }
    });

</script>

</body>
</html>
