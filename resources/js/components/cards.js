/* ====================================
   CARDS COMPONENT
   ==================================== */

:root {
    --card-bg: #ffffff;
    --card-border: #e0e0e0;
    --card-shadow: 0 2px 10px rgba(0,0,0,0.1);
    --card-shadow-hover: 0 5px 20px rgba(0,0,0,0.15);
    --card-title-color: #2c3e50;
    --card-text-color: #666;
    --card-accent: #3498db;
}

/* Base Card */
.card {
    background: var(--card-bg);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
    position: relative;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: var(--card-shadow-hover);
}

/* Course Card */
.course-card {
    background: var(--card-bg);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
    border: 1px solid var(--card-border);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.course-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--card-shadow-hover);
}

.course-image {
    position: relative;
    overflow: hidden;
    height: 200px;
}

.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.course-card:hover .course-image img {
    transform: scale(1.1);
}

.course-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.5));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.course-card:hover .course-image::after {
    opacity: 1;
}

.course-level {
    position: absolute;
    top: 1rem;
    right: 1rem;
    z-index: 2;
    padding: 0.25rem 1rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    background: rgba(255, 255, 255, 0.9);
    color: var(--card-accent);
}

.course-info {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.course-info h3 {
    color: var(--card-title-color);
    margin-bottom: 0.75rem;
    font-size: 1.2rem;
    font-weight: 600;
    line-height: 1.4;
}

.course-info p {
    color: var(--card-text-color);
    margin-bottom: 1rem;
    line-height: 1.6;
    flex: 1;
}

.course-meta {
    display: flex;
    justify-content: space-between;
    color: var(--card-text-color);
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.course-meta span {
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.course-meta i {
    color: var(--card-accent);
}

.course-rating {
    margin: 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.rating-stars {
    color: #f1c40f;
}

.rating-stars i {
    margin-right: 2px;
}

.rating-value {
    color: var(--card-text-color);
    font-size: 0.9rem;
}

.course-price {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--card-border);
}

.price {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--card-title-color);
}

.price.free {
    color: #27ae60;
}

.price del {
    font-size: 0.9rem;
    color: #999;
    margin-left: 0.5rem;
    font-weight: normal;
}

/* Feature Card */
.feature-card {
    background: var(--card-bg);
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--card-accent), #2c3e50);
    transform: translateX(-100%);
    transition: transform 0.5s ease;
}

.feature-card:hover::before {
    transform: translateX(0);
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--card-shadow-hover);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 1.5rem;
    color: var(--card-accent);
}

.feature-card h3 {
    color: var(--card-title-color);
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.feature-card p {
    color: var(--card-text-color);
    line-height: 1.6;
}

/* Review Card */
.review-card {
    background: #f9f9f9;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
    position: relative;
    height: 100%;
}

.review-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--card-shadow-hover);
}

.review-card::before {
    content: '"';
    position: absolute;
    top: -10px;
    left: 20px;
    font-size: 5rem;
    color: var(--card-accent);
    opacity: 0.2;
    font-family: serif;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.reviewer-info h4 {
    color: var(--card-title-color);
    margin-bottom: 0.2rem;
    font-size: 1.1rem;
}

.student-code {
    color: var(--card-text-color);
    font-size: 0.85rem;
}

.review-rating {
    color: #f1c40f;
}

.review-rating i {
    margin-left: 2px;
}

.review-course {
    color: var(--card-accent);
    font-weight: 500;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.review-comment {
    color: var(--card-text-color);
    line-height: 1.6;
    margin-bottom: 1rem;
    font-style: italic;
}

.review-date {
    color: var(--card-text-color);
    font-size: 0.85rem;
    text-align: right;
}

/* Dashboard Card */
.dashboard-card {
    background: var(--card-bg);
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
    height: 100%;
}

.dashboard-card:hover {
    box-shadow: var(--card-shadow-hover);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--card-border);
}

.card-header h3 {
    color: var(--card-title-color);
    font-size: 1.1rem;
    margin: 0;
}

.card-icon {
    width: 40px;
    height: 40px;
    background: rgba(52, 152, 219, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--card-accent);
    font-size: 1.2rem;
}

.card-body {
    color: var(--card-text-color);
}

.card-footer {
    margin-top: 1rem;
    padding-top: 0.5rem;
    border-top: 1px solid var(--card-border);
    text-align: right;
}

/* Card Grid */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .card-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .course-image {
        height: 180px;
    }
    
    .feature-card,
    .review-card {
        padding: 1.5rem;
    }
}