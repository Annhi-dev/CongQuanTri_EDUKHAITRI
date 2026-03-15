/* ====================================
   BUTTONS COMPONENT
   ==================================== */

:root {
    --btn-primary-bg: #3498db;
    --btn-primary-hover: #2980b9;
    --btn-primary-color: #ffffff;
    
    --btn-secondary-bg: #2c3e50;
    --btn-secondary-hover: #34495e;
    --btn-secondary-color: #ffffff;
    
    --btn-success-bg: #27ae60;
    --btn-success-hover: #2ecc71;
    --btn-success-color: #ffffff;
    
    --btn-danger-bg: #e74c3c;
    --btn-danger-hover: #c0392b;
    --btn-danger-color: #ffffff;
    
    --btn-warning-bg: #f39c12;
    --btn-warning-hover: #e67e22;
    --btn-warning-color: #ffffff;
    
    --btn-outline-color: #3498db;
    --btn-outline-border: #3498db;
    --btn-outline-hover-bg: #3498db;
    --btn-outline-hover-color: #ffffff;
}

/* Base Button */
.btn {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    border-radius: 5px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    font-size: 1rem;
    line-height: 1.5;
    font-family: inherit;
    position: relative;
    overflow: hidden;
}

.btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.5s, height 0.5s;
}

.btn:active::after {
    width: 200px;
    height: 200px;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Button Sizes */
.btn-sm {
    padding: 0.4rem 1rem;
    font-size: 0.875rem;
}

.btn-lg {
    padding: 1rem 2rem;
    font-size: 1.125rem;
}

.btn-block {
    display: block;
    width: 100%;
}

/* Button Colors */
.btn-primary {
    background-color: var(--btn-primary-bg);
    color: var(--btn-primary-color);
}

.btn-primary:hover:not(:disabled) {
    background-color: var(--btn-primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
}

.btn-secondary {
    background-color: var(--btn-secondary-bg);
    color: var(--btn-secondary-color);
}

.btn-secondary:hover:not(:disabled) {
    background-color: var(--btn-secondary-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(44, 62, 80, 0.3);
}

.btn-success {
    background-color: var(--btn-success-bg);
    color: var(--btn-success-color);
}

.btn-success:hover:not(:disabled) {
    background-color: var(--btn-success-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
}

.btn-danger {
    background-color: var(--btn-danger-bg);
    color: var(--btn-danger-color);
}

.btn-danger:hover:not(:disabled) {
    background-color: var(--btn-danger-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
}

.btn-warning {
    background-color: var(--btn-warning-bg);
    color: var(--btn-warning-color);
}

.btn-warning:hover:not(:disabled) {
    background-color: var(--btn-warning-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
}

/* Outline Buttons */
.btn-outline {
    background-color: transparent;
    border: 2px solid var(--btn-outline-border);
    color: var(--btn-outline-color);
}

.btn-outline:hover:not(:disabled) {
    background-color: var(--btn-outline-hover-bg);
    color: var(--btn-outline-hover-color);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
}

/* Hero Button (Special) */
.btn-hero {
    display: inline-block;
    padding: 1rem 2.5rem;
    background-color: #ffffff;
    color: var(--btn-primary-bg);
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-hero:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

/* View More Button */
.btn-view-more {
    display: inline-block;
    padding: 1rem 2.5rem;
    background-color: transparent;
    color: var(--btn-primary-bg);
    border: 2px solid var(--btn-primary-bg);
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-view-more:hover {
    background-color: var(--btn-primary-bg);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
}

/* Course Button */
.btn-course {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    background-color: var(--btn-primary-bg);
    color: #ffffff;
    border-radius: 5px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.btn-course:hover {
    background-color: var(--btn-primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
}

/* Login/Register Buttons */
.btn-login {
    padding: 0.5rem 1.5rem;
    border-radius: 5px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    color: var(--btn-primary-bg);
    border: 1px solid var(--btn-primary-bg);
    background: transparent;
}

.btn-login:hover {
    background-color: var(--btn-primary-bg);
    color: #ffffff;
}

.btn-register {
    padding: 0.5rem 1.5rem;
    border-radius: 5px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    background-color: var(--btn-primary-bg);
    color: #ffffff;
    border: 1px solid var(--btn-primary-bg);
}

.btn-register:hover {
    background-color: var(--btn-primary-hover);
    border-color: var(--btn-primary-hover);
}

/* Submit Button */
.btn-submit {
    padding: 1rem 2rem;
    background-color: var(--btn-primary-bg);
    color: #ffffff;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-submit:hover:not(:disabled) {
    background-color: var(--btn-primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Icon Buttons */
.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-icon i {
    font-size: 1.1em;
}

/* Button Groups */
.btn-group {
    display: inline-flex;
    gap: 0.5rem;
}

.btn-group-vertical {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

/* Loading State */
.btn-loading {
    position: relative;
    color: transparent !important;
}

.btn-loading::after {
    content: '';
    position: absolute;
    left: 50%;
    top: 50%;
    width: 20px;
    height: 20px;
    border: 2px solid #ffffff;
    border-top-color: transparent;
    border-radius: 50%;
    transform: translate(-50%, -50%);
    animation: button-spin 0.8s linear infinite;
}

@keyframes button-spin {
    from {
        transform: translate(-50%, -50%) rotate(0deg);
    }
    to {
        transform: translate(-50%, -50%) rotate(360deg);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        width: 100%;
    }
    
    .btn-hero,
    .btn-view-more {
        padding: 0.875rem 2rem;
    }
}