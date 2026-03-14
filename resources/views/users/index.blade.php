@extends('layouts.app')

@section('content')
<h2>User Management</h2>
<button class="btn btn-primary mb-3" id="addUserBtn">Add User</button>

<table id="users-table" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name (Editable)</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>
    </thead>
</table>

<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="userForm">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="user_id">
            <div class="mb-3">
              <label>Name</label>
              <input type="text" class="form-control" id="name">
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" class="form-control" id="email">
            </div>
            <div class="mb-3">
              <label>Phone</label>
              <input type="text" class="form-control" id="phone">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-success">Save</button>
          </div>
        </div>
    </form>
  </div>
</div>

<script>
$(function () {
    let table = $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('users.data') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name', className: 'editable' },   // editable
            { data: 'email', name: 'email', className: 'editable' }, // editable
            { data: 'phone', name: 'phone', className: 'editable' }, // editable
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // Add new
    $('#addUserBtn').click(function(){
        $('#user_id').val('');
        $('#userForm')[0].reset();
        $('#userModal').modal('show');
    });

    // Save user
    $('#userForm').submit(function(e){
        e.preventDefault();
        let id = $('#user_id').val();
        $.ajax({
            url: id ? "/users/"+id : "{{ route('users.store') }}",
            type: id ? "PUT" : "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                name: $('#name').val(),
                email: $('#email').val(),
                phone: $('#phone').val()
            },
            success: function(){
                $('#userModal').modal('hide');
                table.ajax.reload();
            }
        });
    });

    // Edit user (open modal)
    $('#users-table').on('click', '.editBtn', function(){
        let data = table.row($(this).parents('tr')).data();
        $('#user_id').val(data.id);
        $('#name').val(data.name);
        $('#email').val(data.email);
        $('#phone').val(data.phone);
        $('#userModal').modal('show');
    });

    // Inline edit (dbl click on editable column)
    $('#users-table').on('dblclick', 'td.editable', function () {
        let cell = table.cell(this);
        let oldValue = cell.data();
        let rowData = table.row(this).data();
        let columnName = table.column(this).dataSrc(); // 👈 ये बताएगा कौनसा column है (name/email/phone)

        let input = $('<input type="text" class="form-control"/>').val(oldValue);
        $(this).html(input);

        input.focus().blur(function () {
            let newValue = $(this).val();
            if(newValue !== oldValue){
                $.post("{{ route('users.inlineUpdate') }}", {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    id: rowData.id,
                    column: columnName,   // 👈 column name भेजा
                    value: newValue
                }, function(){
                    cell.data(newValue).draw();
                });
            } else {
                cell.data(oldValue).draw();
            }
        });
    });

    // Delete user
    $('#users-table').on('click', '.deleteBtn', function(){
        let id = $(this).data('id');
        if(confirm("Delete this user?")){
            $.ajax({
                url: "/users/"+id,
                type: "DELETE",
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(){
                    table.ajax.reload();
                }
            });
        }
    });
});
</script>
@endsection
