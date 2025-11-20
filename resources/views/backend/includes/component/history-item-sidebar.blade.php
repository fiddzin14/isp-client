<li class="timeline-sidebar">
    <div class="timeline-time">
        <span class="time">{{ $historyItem->created_at->diffForHumans() }}</span>

    </div>
    <div class="timeline-time-right">
        <span class="date">{{ $historyItem->created_at->format('d.m.Y') }}</span>
    </div>

    <div class="timeline-icon">
        <a href="javascript:;" class="{{ $historyItem->class }}">
        </a>
    </div>

    <div class="timeline-body">
        <div class="timeline-header">

            <span class="username"><a href="javascript:;">{{ $historyItem->user->name }}</a> <small></small></span>

        </div>
        <div class="timeline-content">
            <p>
                {!! history()->renderDescription($historyItem->text, $historyItem->assets) !!}
            </p>
        </div>

    </div>
</li>
