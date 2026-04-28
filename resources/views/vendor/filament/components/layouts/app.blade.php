<div class="flex h-screen bg-gray-50 text-gray-900">
<aside class="w-60 bg-white border-r border-gray-200 flex flex-col"> 
<div class="h-14 flex items-center px-4 font-semibold text-sm">
Agence Winair
</div>
<nav  class="flex-1 px-2 space-y-1 text-sm">
    <a class="flex items-center px-3 py-2 rouded hover:bg-gray-100" href="#">Tableau de bord</a>
</nav>
<div class="p-3 border-t text-xs text-gray-500">
    v1.0
</div>
</aside>

<div class="flex-1 flex flex-col">
    <header class="h-14 flex items-center justufy-between px-6  border-b bg-white">
<div class="text-sm text-gray-500">
    Admin/ Tableau de bord
</div>
<div class="flex items-center gap-3 text-sm">User</div>
    </header>
    <main class="flex-1 overflow-y-auto p-8">
<div class="max-w-5xl mx-auto">
    <div class="bg-white border border-gtay-200 rounded-xl p-6">

 {{ $slot }} 
   
</div>
</div>
</main>

</div>
</div>