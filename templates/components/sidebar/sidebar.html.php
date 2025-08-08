<!-- Barre latérale -->
<div id="sidebar" class="bg-white border-r border-gray-200 h-[100vh] fixed w-20 md:w-64 transition-all duration-300 ease-in-out overflow-hidden flex flex-col">
    <!-- En-tête -->
    <div class="p-5 border-b border-gray-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="bg-[#003366] w-10 h-10 rounded-lg flex items-center justify-center">
                <i class="fas fa-palette text-white text-xl"></i>
            </div>
            <h1 class="text-xl font-bold text-[#003366] hidden md:block">MaxIt</h1>
        </div>
        <button id="toggle-sidebar" class="text-gray-500 hover:text-gray-700 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 py-4 px-2 overflow-y-auto">
        <ul class="space-y-1">
            <li>
                <a href="<?= WEB_ROOT ?>/compte" class="sidebar-item flex items-center p-3 rounded-lg text-gray-700 hover:bg-[#F5F8FA] group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-home sidebar-icon text-[#003366] group-hover:text-[#FF6600] transition-transform duration-200"></i>
                    </div>
                    <span class="ml-4 font-medium hidden md:block">Compte</span>
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-item flex items-center p-3 rounded-lg text-gray-700 hover:bg-[#F5F8FA] group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-bell sidebar-icon text-[#FF6600] group-hover:text-[#003366] transition-transform duration-200"></i>
                    </div>
                    <span class="ml-4 font-medium hidden md:block">Setting</span>
                    <span class="ml-auto bg-[#FF6600] text-white text-xs px-2 py-1 rounded-full hidden md:block">3</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- Profil utilisateur -->
    <div class="p-4 border-t border-gray-200">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full bg-[#003366] flex items-center justify-center text-white font-bold">
                JD
            </div>
            <div class="ml-3 hidden md:block">
                <div class="font-medium text-[#003366]">Jean Dupont</div>
                <div class="text-xs text-gray-500">Administrateur</div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggle-sidebar');
        
        toggleBtn.addEventListener('click', function() {
            if (sidebar.classList.contains('w-20')) {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
            } else {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
            }
        });
    });
</script>