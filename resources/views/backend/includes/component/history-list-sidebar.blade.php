<ul class="timeline">
    @each('backend.includes.component.history-item-sidebar', $history, 'historyItem')
</ul>

@if ($paginate)
    <div class="pull-right history-item-pagination" id="history-item-pagination">
        {{ $history->links() }}
    </div>

    <div class="clearfix"></div>
@endif
