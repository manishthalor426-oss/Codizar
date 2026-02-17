<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        .bell-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ff3b3b;
            color: white;
            font-size: 11px;
            padding: 1px 5px;
            border-radius: 50%;
            font-weight: bold;
        }

        .bell-dropdown {
            position: absolute;
            right: 0;
            top: 2.5rem;
            width: 18rem;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 50;
        }

        .bell-dropdown li {
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.875rem;
        }

        .bell-dropdown li:last-child {
            border-bottom: none;
        }

        .bell-dropdown li:hover {
            background: #f9fafb;
        }
      .a{
        margin-left: 92%;
      }
        .bell-icon {
    transition: transform 0.25s ease;
}

.bell-open {
    transform: rotate(20deg); /* dropdown ki taraf jhukna */
}

        button:focus {
    outline: none;
    box-shadow: none;
}

        
    </style>
</head>

<div class="ml-auto a">
    <div x-data="{ open: false}" class="relative">
        
        <audio id="notifySound" src="{{ asset('sound/notify.mp3') }}" preload="auto"></audio>
<button
    @click="
        open = !open;
        if ({{ $count }} > 0) {
            let sound = document.getElementById('notifySound');
            sound.currentTime = 0;
            sound.volume = 0.5;
            sound.play();
        }
    "
    class="relative flex items-center bg-transparent border-0 outline-none focus:outline-none focus:ring-0"
>

    @if($count > 0)
        <i
            class="fa fa-bell-o bell-icon"
            :class="open ? 'bell-open' : ''"
            style="font-size:22px;color:gray;"
        ></i>
        <span class="bell-badge">{{ $count }}</span>
    @else
        <i
            class="fa fa-bell-slash-o bell-icon"
            :class="open ? 'bell-open' : ''"
            style="font-size:22px;color:#9ca3af;"
        ></i>
        <span class="bell-badge">{{ $count }}</span>
    @endif
</button>


        <!-- 📩 Dropdown -->
        <ul x-show="open" x-transition class="bell-dropdown">
            <li style="background:#f3f4f6; color: #374151;">
                <strong style="font-size:13px;">
                    {{ $count }} Notifications
                </strong>
            </li>

            @forelse($products as $product)
                <li>
                    
                    <p style="color:#6b7280;">
                        <span style="color:red;font-size:15px;">#</span>
                    Product "<strong>{{ $product->code }}</strong>" is low in quantity!</p>
                </li>
            @empty
                <li style="color:#6b7280;">
                    No notifications available
                </li>
            @endforelse
        </ul>

    </div>
</div>
