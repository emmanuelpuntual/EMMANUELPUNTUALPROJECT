// assets/dashboard.js

import './styles/dashboard.css';
import $ from 'jquery';
import 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';

document.addEventListener('DOMContentLoaded', () => {
  console.log('✅ Dashboard JS loaded');

  // Sidebar toggle
  const toggle = document.querySelector('.menu-toggle');
  const sidebar = document.getElementById('sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('active'));
  }

  // ✅ Initialize DataTables (for categories, products, users, etc.)
  const tables = [
    { selector: '#categoriesTable', searchPlaceholder: 'Search categories...', infoText: 'categories' },
    { selector: '#productsTable', searchPlaceholder: 'Search products...', infoText: 'products' },
    { selector: '#usersTable', searchPlaceholder: 'Search users...', infoText: 'users' },
  ];

  tables.forEach(({ selector, searchPlaceholder, infoText }) => {
    const table = $(selector);
    if (table.length && !$.fn.DataTable.isDataTable(selector)) {
      table.DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        language: {
          search: "_INPUT_",
          searchPlaceholder,
          lengthMenu: "Show _MENU_ entries",
          info: `Showing _START_ to _END_ of _TOTAL_ ${infoText}`,
        },
      });
      console.log(`✅ DataTable initialized for ${selector}`);
    }
  });
});
