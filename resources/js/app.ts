import '../css/app.css';

// Import any global JavaScript functionality here
console.log('Laravel app loaded');

// Add any global JavaScript functions or utilities here
// For example, you could add functions for common UI interactions,
// AJAX helpers, or other utilities that are used across the application

// Example: Global toast notification system
declare global {
    interface Window {
        showToast: (message: string, type: 'success' | 'error' | 'info' | 'warning') => void;
    }
}

window.showToast = function(message: string, type: 'success' | 'error' | 'info' | 'warning' = 'info') {
    const toast = document.createElement('div');
    const bgColor = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500',
        warning: 'bg-yellow-500'
    };
    
    toast.className = `fixed bottom-4 right-4 ${bgColor[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full opacity-0`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.classList.remove('translate-x-full', 'opacity-0');
    }, 100);
    
    // Animate out and remove
    setTimeout(() => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
};

// Add any other global functionality here