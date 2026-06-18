console.log('logout')

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('logoutButton').addEventListener('click', function(e) {
        
        // Clear session storage
        sessionStorage.clear();
    });
});