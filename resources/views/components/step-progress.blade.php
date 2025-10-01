<!-- Step Progress Component -->
<div class="step-progress-container {{ $class ?? '' }}" data-current-step="{{ $currentStep ?? 1 }}" data-total-steps="{{ $totalSteps ?? 3 }}">
    <div class="step-progress step-{{ $currentStep ?? 1 }}">
        @for($i = 1; $i <= ($totalSteps ?? 3); $i++)
            <div class="step-item {{ $i < ($currentStep ?? 1) ? 'completed' : ($i == ($currentStep ?? 1) ? 'active' : '') }}" id="step{{ $i }}">
                <span class="step-number">{{ $i }}</span>
                @if(isset($labels) && isset($labels[$i-1]))
                    <span class="step-label">{{ $labels[$i-1] }}</span>
                @endif
            </div>
        @endfor
    </div>
</div>

<style>
/* ========================================
   UNIVERSAL STEP PROGRESS COMPONENT
   ======================================== */
.step-progress-container {
    margin: 2rem 0;
}

.step-progress {
    display: flex;
    justify-content: space-between;
    position: relative;
    padding: 0 1rem;
    max-width: 500px;
    margin: 0 auto;
}

.step-progress::before {
    content: '';
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    height: 3px;
    width: calc(100% - 2rem);
    left: 1rem;
    background: linear-gradient(90deg, #e2e8f0 0%, #e2e8f0 100%);
    border-radius: 2px;
    z-index: 1;
}

.step-progress::after {
    content: '';
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    height: 3px;
    width: 0%;
    left: 1rem;
    background: linear-gradient(90deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
    border-radius: 2px;
    z-index: 2;
    transition: width 0.5s ease;
}

.step-progress.step-1::after {
    width: 0%;
}

.step-progress.step-2::after {
    width: 50%;
}

.step-progress.step-3::after {
    width: calc(100% - 45px);
}

.step-item {
    position: relative;
    z-index: 3;
    background: white;
    width: 45px;
    height: 45px;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1rem;
    color: #64748b;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.step-item.active {
    border-color: var(--primary-blue);
    color: var(--primary-blue);
    background: #fff;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.step-item.completed {
    border-color: #22c55e;
    background: #22c55e;
    color: white;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
}

.step-item.completed .step-number {
    display: none;
}

.step-item.completed::before {
    content: '✓';
    position: absolute;
    font-size: 1.2rem;
    font-weight: bold;
}

.step-label {
    position: absolute;
    top: calc(100% + 0.75rem);
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.875rem;
    font-weight: 500;
    color: #64748b;
    white-space: nowrap;
    background: rgba(255, 255, 255, 0.9);
    padding: 0.25rem 0.5rem;
    border-radius: 8px;
    backdrop-filter: blur(4px);
}

.step-item.active .step-label {
    color: var(--primary-blue);
    font-weight: 600;
}

.step-item.completed .step-label {
    color: #22c55e;
    font-weight: 600;
}

/* Auth specific styling */
.auth-page .step-progress-container {
    margin: 2.5rem 0 3rem 0;
}

.auth-page .step-progress {
    max-width: 400px;
}

/* Public page specific styling */
.public-page .step-progress-container {
    margin: 2rem 0;
}

.public-page .step-progress {
    max-width: 400px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .step-progress {
        padding: 0 0.5rem;
        max-width: 350px;
    }
    
    .step-progress::before {
        left: 30px;
        width: calc(100% - 60px);
    }
    
    .step-progress::after {
        left: 30px;
    }
    
    .step-progress.step-2::after {
        width: calc(50% - 30px);
    }
    
    .step-progress.step-3::after {
        width: calc(100% - 40px);
    }
    
    .step-item {
        width: 40px;
        height: 40px;
        font-size: 0.9rem;
    }
    
    .step-label {
        font-size: 0.8rem;
        padding: 0.2rem 0.4rem;
    }
}

@media (max-width: 576px) {
    .step-progress {
        padding: 0 0.5rem;
        max-width: 300px;
    }
    
    .step-progress::before {
        left: 25px;
        width: calc(100% - 50px);
    }
    
    .step-progress::after {
        left: 25px;
    }
    
    .step-progress.step-2::after {
        width: calc(50% - 25px);
    }
    
    .step-progress.step-3::after {
        width: calc(100% - 35px);
    }
    
    .step-item {
        width: 35px;
        height: 35px;
        font-size: 0.85rem;
    }
    
    .step-label {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }
}
</style>
