@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="dashboard-ultra-minimal">
    <div class="container-fluid">
        <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 140px);">
            <div class="col-12 text-center">
                <!-- Time -->
                <div class="time-ultra" id="currentTime">
                    {{ now()->format('H:i') }}
                </div>
                
                <!-- Date -->
                <div class="date-ultra mb-4" id="currentDate">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                
                <!-- Greeting -->
                <div class="greeting-ultra mb-2" id="greetingText">
                    @php
                        $hour = now()->format('H');
                        if ($hour >= 5 && $hour < 12) {
                            echo 'Good Morning';
                        } elseif ($hour >= 12 && $hour < 15) {
                            echo 'Good Afternoon';
                        } elseif ($hour >= 15 && $hour < 18) {
                            echo 'Good Evening';
                        } else {
                            echo 'Good Night';
                        }
                    @endphp
                </div>
                
                <!-- Admin Name -->
                <div class="admin-ultra mb-3">
                    {{ Auth::guard('admin')->user()->name }}
                </div>
                
                <!-- Welcome Message -->
                <div class="welcome-ultra">
                    Welcome back
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-ultra-minimal {
        min-height: 100vh;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .time-ultra {
        font-size: 5rem;
        font-weight: 300;
        color: #4361ee;
        margin-bottom: 10px;
        font-variant-numeric: tabular-nums;
        letter-spacing: -1.5px;
    }
    
    .date-ultra {
        font-size: 1.1rem;
        color: #64748b;
        font-weight: 400;
    }
    
    .greeting-ultra {
        font-size: 2rem;
        font-weight: 400;
        color: #334155;
        margin-top: 20px;
    }
    
    .admin-ultra {
        font-size: 1.5rem;
        font-weight: 500;
        color: #4361ee;
    }
    
    .welcome-ultra {
        font-size: 1rem;
        color: #94a3b8;
        font-weight: 300;
        margin-top: 10px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .time-ultra {
            font-size: 3.5rem;
        }
        
        .greeting-ultra {
            font-size: 1.5rem;
        }
        
        .admin-ultra {
            font-size: 1.2rem;
        }
    }
    
    @media (max-width: 576px) {
        .time-ultra {
            font-size: 2.8rem;
        }
        
        .greeting-ultra {
            font-size: 1.3rem;
        }
        
        .date-ultra {
            font-size: 0.9rem;
        }
    }
</style>

<script>
    // Simple time update
    function updateTime() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const timeElement = document.getElementById('currentTime');
        
        if (timeElement) {
            timeElement.textContent = `${hours}:${minutes}`;
        }
    }
    
    // Update every minute
    document.addEventListener('DOMContentLoaded', function() {
        updateTime();
        setInterval(updateTime, 60000);
    });
</script>
@endsection