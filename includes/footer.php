    </div> <!-- Close main container -->
    
    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4"><?php echo APP_NAME; ?></h3>
                    <p class="text-gray-400 text-sm">
                        A comprehensive academic management system demonstrating advanced SQL features 
                        and database operations.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="index.php" class="text-gray-400 hover:text-white transition"><i class="fas fa-angle-right mr-2"></i>Dashboard</a></li>
                        <li><a href="sql_features.php" class="text-gray-400 hover:text-white transition"><i class="fas fa-angle-right mr-2"></i>SQL Features Index</a></li>
                        <li><a href="reports.php" class="text-gray-400 hover:text-white transition"><i class="fas fa-angle-right mr-2"></i>Reports & Analytics</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">SQL Features Implemented</h3>
                    <div class="flex flex-wrap gap-1">
                        <span class="sql-badge sql-select">SELECT</span>
                        <span class="sql-badge sql-join">JOINS</span>
                        <span class="sql-badge sql-aggregate">AGGREGATE</span>
                        <span class="sql-badge sql-view">VIEWS</span>
                        <span class="sql-badge sql-procedure">PROCEDURES</span>
                        <span class="sql-badge sql-advanced">CTE</span>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Version <?php echo APP_VERSION; ?>. Built with PHP & MySQL.</p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript for tooltips and interactivity -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });
        });
        
        // Confirm delete actions
        function confirmDelete(message) {
            return confirm(message || 'Are you sure you want to delete this record?');
        }
        
        // Print function
        function printPage() {
            window.print();
        }
        
        // Sort table by clicking column header with AJAX (no page reload)
        function sortBy(column) {
            const urlParams = new URLSearchParams(window.location.search);
            const currentSort = urlParams.get('sort');
            const currentOrder = urlParams.get('order') || 'ASC';
            
            // Determine new order
            let newOrder;
            if (currentSort === column) {
                newOrder = currentOrder === 'ASC' ? 'DESC' : 'ASC';
            } else {
                newOrder = 'ASC';
            }
            
            // Update URL parameters
            urlParams.set('sort', column);
            urlParams.set('order', newOrder);
            
            // Update URL without reload
            const newUrl = window.location.pathname + '?' + urlParams.toString();
            window.history.pushState({path: newUrl}, '', newUrl);
            
            // Update sort arrows immediately (optimistic update)
            updateSortArrows(column, newOrder);
            
            // Fetch sorted data via AJAX
            fetch(newUrl)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Find and replace the table body
                const newTableBody = doc.querySelector('tbody');
                const currentTableBody = document.querySelector('tbody');
                
                if (newTableBody && currentTableBody) {
                    currentTableBody.innerHTML = newTableBody.innerHTML;
                }
                
                // Update result count if exists
                const newResultCount = doc.querySelector('.text-sm.font-normal.text-gray-500');
                const currentResultCount = document.querySelector('.text-sm.font-normal.text-gray-500');
                if (newResultCount && currentResultCount) {
                    currentResultCount.textContent = newResultCount.textContent;
                }
            })
            .catch(error => {
                console.error('Error loading sorted data:', error);
                // Fallback to full page reload on error
                window.location.search = urlParams.toString();
            });
        }
        
        // Update sort arrow icons
        function updateSortArrows(activeColumn, order) {
            // Remove all active sort indicators
            document.querySelectorAll('th[onclick^="sortBy"] i').forEach(icon => {
                icon.className = 'fas fa-sort text-gray-400';
            });
            
            // Add active sort indicator to clicked column
            document.querySelectorAll('th[onclick^="sortBy"]').forEach(th => {
                const columnName = th.getAttribute('onclick').match(/sortBy\('([^']+)'\)/);
                if (columnName && columnName[1] === activeColumn) {
                    const icon = th.querySelector('i');
                    if (icon) {
                        if (order === 'ASC') {
                            icon.className = 'fas fa-sort-up text-blue-600';
                        } else {
                            icon.className = 'fas fa-sort-down text-blue-600';
                        }
                    }
                }
            });
        }
        
        // Initialize sort arrows on page load
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const currentSort = urlParams.get('sort');
            const currentOrder = urlParams.get('order') || 'ASC';
            
            if (currentSort) {
                updateSortArrows(currentSort, currentOrder);
            }
        });
        
        // Handle browser back/forward buttons
        window.addEventListener('popstate', function(event) {
            location.reload();
        });
    </script>
</body>
</html>
