  <!--   Core JS Files   -->
  <script src="{{ env('APP_URL') . asset('admin_files/assets/js/core/popper.min.js') }}"></script>
  <script src="{{ env('APP_URL') . asset('admin_files/assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ env('APP_URL') . asset('admin_files/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ env('APP_URL') . asset('admin_files/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script>
      var win = navigator.platform.indexOf('Win') > -1;
      if (win && document.querySelector('#sidenav-scrollbar')) {
          var options = {
              damping: '0.5'
          }
          Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
      }
  </script>

  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ env('APP_URL') . asset('admin_files/assets/js/soft-ui-dashboard.min.js?v=1.0.3') }}"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.0.3/js/dataTables.bootstrap5.js"></script>
  <script>
      new DataTable("#example");
  </script>
  <script>
      function deleteItem(id) {
          item_id_delete.value = id;
      }

      function editItem(i) {
          let jsonString = i.replace(/[\x00-\x1F\x7F]/g, '');
          const item = JSON.parse(jsonString)
          item_id_edit.value = item.id;
          @isset($inputs)
              const inputs = @json($inputs); // Use the inputs array from the controller
              inputs.forEach(input => {
                  const field = document.querySelector(`#edit [name="${input.name}"]`);
                  console.log(field)
                  if (field) {
                      if (input.type === 'file' && (input.name == 'logo' || input.name == 'logo_url' || input
                              .name == 'img')) {
                          const preview = document.getElementById('logo-preview');
                          if (preview) {
                              if (item.logo) {
                                  preview.src = `{{ env('APP_URL') }}/${item.logo}`;
                              } else {
                                  preview.src = `{{ env('APP_URL') }}/${item.img}`;
                              }
                          }
                      } else if (input.type === 'radio') {} else if (input.type === 'select') {
                          field.value = item[input.name];
                      } else if (input.type === 'textarea') {
                          let n = input.name
                          field.innerHTML = item[input.name] || '';
                      } else {
                          field.value = item[input.name] || '';
                      }
                  }
              });
          @endisset
      }
  </script>
  @stack('script')
  </body>

  </html>
