// Universal Bootstrap component fix for all pages
(function() {
    'use strict';
    
    let isBootstrapReady = false;
    
    function waitForBootstrap(callback) {
        if (typeof bootstrap !== 'undefined') {
            isBootstrapReady = true;
            callback();
        } else {
            setTimeout(function() {
                waitForBootstrap(callback);
            }, 100);
        }
    }
    
    function initializeAllComponents() {
        // Initialize dropdowns
        initializeDropdowns();
        
        // Initialize other Bootstrap components
        initializeModals();
        initializeCollapses();
        initializeTooltips();
    }
    
    function initializeDropdowns() {
        // Handle navigation dropdowns manually (more reliable)
        const navDropdowns = ['officerDropdown', 'adminDropdown'];
        
        navDropdowns.forEach(function(dropdownId) {
            const dropdown = document.getElementById(dropdownId);
            if (dropdown) {
                dropdown.removeEventListener('click', handleDropdownClick);
                dropdown.addEventListener('click', handleDropdownClick);
            }
        });
        
        // Handle other dropdowns with Bootstrap if available
        if (isBootstrapReady) {
            const otherDropdowns = document.querySelectorAll('[data-bs-toggle="dropdown"]:not(#officerDropdown):not(#adminDropdown)');
            otherDropdowns.forEach(function(element) {
                try {
                    new bootstrap.Dropdown(element);
                } catch (error) {
                    // Fallback to manual handling
                    element.removeEventListener('click', handleDropdownClick);
                    element.addEventListener('click', handleDropdownClick);
                }
            });
        }
        
        // Close dropdowns when clicking outside
        document.removeEventListener('click', handleOutsideClick);
        document.addEventListener('click', handleOutsideClick);
    }
    
    function initializeModals() {
        if (!isBootstrapReady) return;
        
        const modalTriggers = document.querySelectorAll('[data-bs-toggle="modal"]');
        modalTriggers.forEach(function(trigger) {
            try {
                const targetId = trigger.getAttribute('data-bs-target');
                if (targetId) {
                    const modal = document.querySelector(targetId);
                    if (modal && !modal._bootstrapModal) {
                        modal._bootstrapModal = new bootstrap.Modal(modal);
                        
                        // Ensure dropdowns work inside modals
                        modal.addEventListener('shown.bs.modal', function() {
                            const modalDropdowns = modal.querySelectorAll('[data-bs-toggle="dropdown"]');
                            modalDropdowns.forEach(function(dropdown) {
                                if (!dropdown._bootstrapDropdown) {
                                    try {
                                        dropdown._bootstrapDropdown = new bootstrap.Dropdown(dropdown);
                                    } catch (error) {
                                        // Fallback to manual handling
                                        dropdown.addEventListener('click', handleDropdownClick);
                                    }
                                }
                            });
                        });
                    }
                }
            } catch (error) {
                console.warn('Failed to initialize modal:', error);
            }
        });
    }
    
    function initializeCollapses() {
        if (!isBootstrapReady) return;
        
        const collapseTriggers = document.querySelectorAll('[data-bs-toggle="collapse"]');
        collapseTriggers.forEach(function(trigger) {
            try {
                const targetId = trigger.getAttribute('data-bs-target');
                if (targetId) {
                    const collapse = document.querySelector(targetId);
                    if (collapse && !collapse._bootstrapCollapse) {
                        collapse._bootstrapCollapse = new bootstrap.Collapse(collapse, {
                            toggle: false
                        });
                    }
                }
            } catch (error) {
                console.warn('Failed to initialize collapse:', error);
            }
        });
    }
    
    function initializeTooltips() {
        if (!isBootstrapReady) return;
        
        const tooltipElements = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltipElements.forEach(function(element) {
            try {
                if (!element._bootstrapTooltip) {
                    element._bootstrapTooltip = new bootstrap.Tooltip(element);
                }
            } catch (error) {
                console.warn('Failed to initialize tooltip:', error);
            }
        });
    }
    
    function handleDropdownClick(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const menu = this.nextElementSibling;
        if (menu && menu.classList.contains('dropdown-menu')) {
            try {
                // Close other dropdowns first
                document.querySelectorAll('.dropdown-menu.show').forEach(function(otherMenu) {
                    if (otherMenu !== menu) {
                        otherMenu.classList.remove('show');
                        const otherToggle = otherMenu.previousElementSibling;
                        if (otherToggle && otherToggle.setAttribute) {
                            otherToggle.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
                
                // Toggle this dropdown
                const isShowing = menu.classList.contains('show');
                if (isShowing) {
                    menu.classList.remove('show');
                    this.setAttribute('aria-expanded', 'false');
                } else {
                    menu.classList.add('show');
                    this.setAttribute('aria-expanded', 'true');
                }
            } catch (error) {
                console.warn('Error toggling dropdown:', error);
            }
        }
    }
    
    function handleOutsideClick(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                menu.classList.remove('show');
                const toggle = menu.previousElementSibling;
                if (toggle) {
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    }
    
    // Initialize when DOM is ready
    function initialize() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                waitForBootstrap(initializeAllComponents);
            });
        } else {
            waitForBootstrap(initializeAllComponents);
        }
    }
    
    // Start initialization
    initialize();
    
    // Re-initialize after page load to catch any dynamically added content
    window.addEventListener('load', function() {
        setTimeout(function() {
            waitForBootstrap(initializeAllComponents);
        }, 500);
    });
    
    // Expose a global function to re-initialize components (useful for dynamic content)
    window.reinitializeBootstrapComponents = function() {
        waitForBootstrap(initializeAllComponents);
    };
    
})();

// Additional utility functions for dynamic content
window.initializeNewDropdowns = function(container) {
    container = container || document;
    
    // Initialize new dropdowns in the container
    const newDropdowns = container.querySelectorAll('[data-bs-toggle="dropdown"]:not([data-initialized])');
    newDropdowns.forEach(function(dropdown) {
        dropdown.setAttribute('data-initialized', 'true');
        
        if (dropdown.id === 'officerDropdown' || dropdown.id === 'adminDropdown') {
            dropdown.addEventListener('click', handleDropdownClick);
        } else if (isBootstrapReady) {
            try {
                new bootstrap.Dropdown(dropdown);
            } catch (error) {
                dropdown.addEventListener('click', handleDropdownClick);
            }
        }
    });
    
    // Initialize new modals
    if (isBootstrapReady) {
        const newModals = container.querySelectorAll('[data-bs-toggle="modal"]:not([data-initialized])');
        newModals.forEach(function(trigger) {
            trigger.setAttribute('data-initialized', 'true');
            const targetId = trigger.getAttribute('data-bs-target');
            if (targetId) {
                const modal = document.querySelector(targetId);
                if (modal && !modal._bootstrapModal) {
                    modal._bootstrapModal = new bootstrap.Modal(modal);
                }
            }
        });
    }
};

// Function to fix common dropdown issues
window.fixDropdownIssues = function() {
    // Ensure all dropdown menus have proper positioning
    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
        const parent = menu.parentElement;
        if (parent && parent.classList.contains('dropdown')) {
            parent.style.position = 'relative';
        }
    });
    
    // Fix z-index issues
    document.querySelectorAll('.navbar .dropdown-menu').forEach(function(menu) {
        menu.style.zIndex = '1000';
    });
    
    // Fix modal dropdown z-index
    document.querySelectorAll('.modal .dropdown-menu').forEach(function(menu) {
        menu.style.zIndex = '1060';
    });
};

// Auto-fix issues on load
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(window.fixDropdownIssues, 100);
});