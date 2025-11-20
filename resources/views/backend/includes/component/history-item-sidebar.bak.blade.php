<li>
    <div class="timeline-time" style="padding-right:8px">
        <span class="date">{{ $historyItem->created_at->format('d M') }}</span>
        <span class="time" style="font-size:12px; font-weight:bold">{{ $historyItem->created_at->format('H:i') }}</span>

    </div>

    <div class="timeline-icon">
        <a href="javascript:;" class="{{ $historyItem->class }}">
        </a>
    </div>

    <div class="timeline-body" style="margin-right:0; margin-left: 30%;">
        <div class="timeline-header" style="padding-bottom: 0; line-height: 18px;">

            <span class="username" style="font-size:12px;font-weight:bold"><a href="javascript:;">{{ $historyItem->user->name }}</a> <small></small></span>

        </div>
        <div class="timeline-content">
            <p style="margin-bottom: 5px;font-size: 12px;">
                {!! history()->renderDescription($historyItem->text, $historyItem->assets) !!}
            </p>
        </div>

    </div>
</li>
