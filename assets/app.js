import './bootstrap.js';
import './styles/app.css';

// ✅ jQuery
import $ from 'jquery';
window.$ = $;
window.jQuery = $;

// ✅ DataTables (offline via npm / Encore)
import 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';

// ✅ Initialize DataTables safely
$(document).ready(function() {
  const tables = [
    { selector: '#categoriesTable', searchPlaceholder: 'Search categories...', infoText: 'categories' },
    { selector: '#productsTable', searchPlaceholder: 'Search products...', infoText: 'products' },
    { selector: '#usersTable', searchPlaceholder: 'Search users...', infoText: 'users' },
  ];

  tables.forEach(({ selector, searchPlaceholder, infoText }) => {
    const table = $(selector);

    if (table.length) {
      // Prevent double initialization
      if (!$.fn.DataTable.isDataTable(selector)) {
        table.DataTable({
          paging: true,
          searching: true,
          ordering: true,
          info: true,
          responsive: true,
          pageLength: 5,
          lengthMenu: [5, 10, 25, 50],
          language: {
            search: "_INPUT_",
            searchPlaceholder: searchPlaceholder,
            lengthMenu: "Show _MENU_ entries",
            info: `Showing _START_ to _END_ of _TOTAL_ ${infoText}`
          }
        });
        console.log(`✅ DataTable initialized for ${selector}`);
      } else {
        console.log(`⚠️ DataTable already initialized for ${selector}`);
      }
    }
  });
});
