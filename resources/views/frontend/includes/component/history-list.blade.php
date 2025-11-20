<ul class="timeline" id="timeline-ul-sidebar">
    @each('frontend.includes.component.history-item', $history, 'historyItem')
</ul>

@if ($paginate)
    <div class="pull-right history-item-pagination" id="history-item-pagination">
        {{ $history->links() }}
    </div>

    <div class="clearfix"></div>
@endif
