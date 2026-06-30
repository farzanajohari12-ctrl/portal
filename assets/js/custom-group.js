
      $(document).ready(function(){
        $(document).on('click', '.basicModal', function(){
          var id=$(this).val();
          var g_name=$('#groupname'+id).text();
          var tarikh=$('#tarikh'+id).text();
      
          $('#basicModal').modal('show');
          $('#gname').val(g_name);
          $('#gdate').val(tarikh);
         
        });
      });
