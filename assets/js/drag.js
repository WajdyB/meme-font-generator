/**
 * Drag and Drop functionality for text overlays
 * Handles both mouse and touch events for responsive design
 */

class TextDragger {
    constructor() {
        this.draggedElement = null;
        this.offsetX = 0;
        this.offsetY = 0;
        this.isDragging = false;
        
        this.init();
    }
    
    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setupEventListeners());
        } else {
            this.setupEventListeners();
        }
    }
    
    setupEventListeners() {
        // Get all draggable text overlays
        const textOverlays = document.querySelectorAll('.text-overlay');
        
        textOverlays.forEach(overlay => {
            // Mouse events
            overlay.addEventListener('mousedown', (e) => this.startDrag(e));
            document.addEventListener('mousemove', (e) => this.drag(e));
            document.addEventListener('mouseup', () => this.endDrag());
            
            // Touch events for mobile
            overlay.addEventListener('touchstart', (e) => this.startDrag(e), { passive: false });
            document.addEventListener('touchmove', (e) => this.drag(e), { passive: false });
            document.addEventListener('touchend', () => this.endDrag());
            
            // Prevent default drag behavior
            overlay.addEventListener('dragstart', (e) => e.preventDefault());
        });
        
        // Prevent text selection while dragging
        document.addEventListener('selectstart', (e) => {
            if (this.isDragging) {
                e.preventDefault();
            }
        });
    }
    
    startDrag(e) {
        e.preventDefault();
        
        const target = e.target.closest('.text-overlay');
        if (!target) return;
        
        this.draggedElement = target;
        this.isDragging = true;
        
        // Add dragging class for visual feedback
        target.classList.add('dragging');
        
        // Calculate offset
        const rect = target.getBoundingClientRect();
        const clientX = e.type === 'mousedown' ? e.clientX : e.touches[0].clientX;
        const clientY = e.type === 'mousedown' ? e.clientY : e.touches[0].clientY;
        
        this.offsetX = clientX - rect.left;
        this.offsetY = clientY - rect.top;
        
        // Prevent text selection
        document.body.style.userSelect = 'none';
        document.body.style.webkitUserSelect = 'none';
        document.body.style.mozUserSelect = 'none';
        document.body.style.msUserSelect = 'none';
    }
    
    drag(e) {
        if (!this.isDragging || !this.draggedElement) return;
        
        e.preventDefault();
        
        const clientX = e.type === 'mousemove' ? e.clientX : e.touches[0].clientX;
        const clientY = e.type === 'mousemove' ? e.clientY : e.touches[0].clientY;
        
        // Get the image preview container
        const imagePreview = document.querySelector('.image-preview');
        if (!imagePreview) return;
        
        const imageRect = imagePreview.getBoundingClientRect();
        const image = imagePreview.querySelector('img');
        
        if (!image) return;
        
        // Calculate position relative to the image
        let newX = clientX - imageRect.left - this.offsetX;
        let newY = clientY - imageRect.top - this.offsetY;
        
        // Constrain to image boundaries
        const maxX = imageRect.width - this.draggedElement.offsetWidth;
        const maxY = imageRect.height - this.draggedElement.offsetHeight;
        
        newX = Math.max(0, Math.min(newX, maxX));
        newY = Math.max(0, Math.min(newY, maxY));
        
        // Update position
        this.draggedElement.style.left = newX + 'px';
        this.draggedElement.style.top = newY + 'px';
        this.draggedElement.style.transform = 'none'; // Remove the default translateX(-50%)
        
        // Store position data for server-side processing
        this.draggedElement.dataset.x = newX;
        this.draggedElement.dataset.y = newY;
    }
    
    endDrag() {
        if (!this.isDragging || !this.draggedElement) return;
        
        this.isDragging = false;
        this.draggedElement.classList.remove('dragging');
        this.draggedElement = null;
        
        // Restore text selection
        document.body.style.userSelect = '';
        document.body.style.webkitUserSelect = '';
        document.body.style.mozUserSelect = '';
        document.body.style.msUserSelect = '';
    }
    
    // Method to reset text positions
    resetPositions() {
        const textOverlays = document.querySelectorAll('.text-overlay');
        textOverlays.forEach(overlay => {
            overlay.style.left = '';
            overlay.style.top = '';
            overlay.style.transform = 'translateX(-50%)';
            delete overlay.dataset.x;
            delete overlay.dataset.y;
        });
    }
    
    // Method to get current positions
    getPositions() {
        const positions = {};
        const textOverlays = document.querySelectorAll('.text-overlay');
        
        textOverlays.forEach(overlay => {
            const type = overlay.classList.contains('top-text') ? 'top' : 'bottom';
            positions[type] = {
                x: overlay.dataset.x || 0,
                y: overlay.dataset.y || 0
            };
        });
        
        return positions;
    }
}

// Initialize drag functionality when the page loads
let textDragger;

// Wait for the page to load and then initialize
window.addEventListener('load', () => {
    // Initialize after a short delay to ensure all elements are rendered
    setTimeout(() => {
        textDragger = new TextDragger();
    }, 100);
});

// Export for global access (if needed)
window.TextDragger = TextDragger; 