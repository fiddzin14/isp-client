@extends('frontend.layouts.default',[
    'boxedLayout' => false,
    'headerInverse' => false,
    'headerMenu' => false,
    'headerMegaMenu' => false,
    'bodyExtraClass' => '',
    'sidebarTwo' => false,
    'sidebarSearch' => false,
    'topMenu' => true,

    'sidebarRight' => false,
    'sidebarLight' => false,
    'sidebarWide' => false,
    'sidebarHide' => true,
    'sidebarMinified' => false,
    'contentFullHeight' => true,
    'contentFullWidth' => true,
    'contentInverseMode' => null,

    'showSearch' => false,
    'showNotifications' => false,

    'hideBreadcrumbs' => true,
    // 'hideFooter' => null,
])
@section('title', 'Notifications')

@php
if(config('main.frontend.template') == 'transparent') {
    $panel_bg= '';
    $list_bg= '';
} else {
    $panel_bg= 'bg-light';
    $list_bg= 'bg-white';
}
@endphp

@section('content')
    @if(config('main.frontend.template') == 'transparent')
	<div class="vertical-box with-grid inbox">
    @else
    <div class="vertical-box with-grid inbox {{$panel_bg}}">
    @endif
		<div class="vertical-box-column width-200">
			<div class="vertical-box">
				<div class="wrapper">
					<div class="d-flex align-items-center justify-content-center">
						<a href="#emailNav" data-toggle="collapse" class="btn btn-inverse btn-sm mr-auto d-block d-lg-none">
							<i class="fa fa-folder-open"></i>
						</a>
            <a href="#" class="btn btn-outline p-l-40 p-r-40 btn-sm">
									{{__('notifications.header')}}
								</a>
					</div>
				</div>
				<div class="vertical-box-row collapse d-lg-table-row" id="emailNav">
					<div class="vertical-box-cell">
						<div class="vertical-box-inner-cell">
							<div data-scrollbar="true" data-height="100%">
								<div class="wrapper p-0">
                                <div class="nav-title"><b>{{__('notifications.folder')}}</b></div>
									<ul class="nav nav-inbox">
										<li id="folder-all" class="active"><a href="javascript:;" onclick="javascript:loadAllNotifications();"><i class="fa fa-inbox fa-fw m-r-5"></i> {{__('notifications.folder_all')}}</a></li>
										<li id="folder-unread"><a href="javascript:;" onclick="javascript:loadUnreadNotifications();"><i class="fa fa-envelope fa-fw m-r-5"></i> {{__('notifications.folder_unread')}}</a></li>
										<li id="folder-read"><a href="javascript:;" onclick="javascript:loadReadNotifications();"><i class="fa fa-envelope-open fa-fw m-r-5"></i> {{__('notifications.folder_read')}}</a></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="vertical-box-column">
			<div class="vertical-box">
				<div class="wrapper">
					<div class="btn-toolbar align-items-center">
						<div class="custom-control custom-checkbox mr-2">
							<input type="checkbox" class="form-check-input" data-checked="email-checkbox" id="emailSelectAll" data-change="email-select-all" />
							<label class="form-check-label" for="emailSelectAll"></label>
						</div>
						<button class="btn btn-sm btn-white mr-2" onclick="javascript:refresh();"><i class="fa fa-redo"></i></button>
						<div class="btn-group">
							<button class="btn btn-sm btn-white hide" data-email-action="delete"><i class="fa fa-times mr-2"></i> <span class="hidden-xs">{{__('notifications.delete')}}</span></button>
                            <button class="btn btn-sm btn-white hide" data-email-action="read"><i class="fa fa-folder mr-2"></i> <span class="hidden-xs">{{__('notifications.mark_as_read')}}</span></button>
						</div>
						<div class="btn-group ml-auto">
							<button class="btn btn-white btn-sm" id="btn-prev" onclick="javascript:prevPage();">
								<i class="fa fa-chevron-left"></i>
							</button>
							<button class="btn btn-white btn-sm" id="btn-next" onclick="javascript:nextPage();">
								<i class="fa fa-chevron-right"></i>
							</button>
						</div>
					</div>
				</div>
				<div class="vertical-box-row">
					<div class="vertical-box-cell">
						<div class="vertical-box-inner-cell {{$list_bg}}">
							<div data-scrollbar="true" data-height="100%">
								<ul class="list-group list-group-lg no-radius list-email" id="notification-content">
									<li class="p-15 text-center"><div class="p-20"><i class="fa fa-trash fa-5x text-silver"></i></div> {{__('notifications.folder_is_empty')}}</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<div class="wrapper clearfix d-flex align-items-center">
					<div class="text-inverse f-w-600" id="total_counter">{{__('notifications.messages')}}</div>
					<div class="btn-group ml-auto">
						<button class="btn btn-white btn-sm" id="btn-prev2" onclick="javascript:prevPage();">
							<i class="fa fa-fw fa-chevron-left"></i>
						</button>
						<button class="btn btn-white btn-sm" id="btn-next2" onclick="javascript:nextPage();">
							<i class="fa fa-fw fa-chevron-right"></i>
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>

    {{-- INFO MODAL --}}

    <div id="info-modal" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{__('notifications.message')}}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:0;">
                    <div data-scrollbar="true" data-height="100%" id="notification-wrapper">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal">{{trans('buttons.general.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection



@push('after-scripts')
<script>

var current_page = 1;
var type= 'all';

var infoModal = $('div#info-modal');
var infoForm  = $('form#info-form');


$(document).on("click", "#delete-link", function (event) {
    event.preventDefault();
    var itemid = $(this).data('id');
    var target = $(this).attr('href');
    deleteForm.attr('action',target);
    deleteForm.find('input[name=id]').val(itemid);
    deleteModal.find('.modal-body p').html('{!!__('alerts.frontend.users.modal.delete.text')!!}');
    submitBtn.show();
    deleteModal.modal('show');
});

function prevPage() {
    if (current_page > 1) {
        current_page -= 1;
    } else {
        current_page = 1;
    }

    loadNotifications(current_page);
}

function nextPage() {
    current_page += 1;
    loadNotifications(current_page);
}

function refresh() {
    loadNotifications(current_page);
}

function formatNumber(num) {
  return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
}

function loadNotifications(page = 1) {
    $.ajax({
        url:      '{{ route('frontend.notification.data') }}',
        type:     'POST',
        dataType: 'html',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data:     {'page': page,'type': type},
        success: function(data) {
            result = JSON.parse(data);
            updateNotifications(data);
            updateFolder(type);
        },
        error: function() {
            //
        }
    });
}

function loadAllNotifications() {
    current_page=1;
    type = 'all';
    loadNotifications();
}

function loadUnreadNotifications() {
    current_page=1;
    type = 'unread';
    loadNotifications();
}

function loadReadNotifications() {
    current_page=1;
    type = 'read';
    loadNotifications();
}

function updateFolder(type) {
    $('#folder-all').removeClass('active');
    $('#folder-unread').removeClass('active');
    $('#folder-read').removeClass('active');

    $('#folder-'+type).addClass('active');
}

function markAsReadNotifications(ids) {
    $.ajax({
        url:      '{{ route('frontend.notification.mark') }}',
        type:     'POST',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data:     {'id': ids},
        success: function(data) {
            clearEmailActionButtonStatus();
        },
        error: function() {
            //
        }
    });
}

function deleteNotifications(ids) {
    $.ajax({
        url:      '{{ route('frontend.notification.delete') }}',
        type:     'POST',
        dataType: 'html',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data:     {'id': ids},
        success: function(data) {
            handleEmailActionButtonStatus();
            //re-load notifications
            loadNotifications();
            $('[data-notification-action]').remove();
            getToolbarNotification();
        },
        error: function() {
            //
        }
    });
}

function getNotificationDetail(id) {
    $.ajax({
        url:      '{{ route('frontend.notification.index') }}' + '/' + id,
        type:     'GET',
        dataType: 'html',
        success: function(data) {
            $('#notification-wrapper').html(data);
            infoModal.modal('show');
        },
        error: function() {
            return ' ';
        }
    });
}

function updateNotifications(data)
{
    items = JSON.parse(data);
    if(result.prev_page_url == undefined) {
        btnPrev = document.getElementById('btn-prev');
        btnPrev.classList.add('disabled');
        btnPrev.setAttribute('disabled',true);
        btnPrev2 = document.getElementById('btn-prev2');
        btnPrev2.classList.add('disabled');
        btnPrev2.setAttribute('disabled',true);
    } else {
        btnPrev = document.getElementById('btn-prev');
        btnPrev.classList.remove('disabled');
        btnPrev.removeAttribute('disabled');
        btnPrev2 = document.getElementById('btn-prev2');
        btnPrev2.classList.remove('disabled');
        btnPrev2.removeAttribute('disabled');
    }

    if(result.next_page_url == undefined) {
        btnNext = document.getElementById('btn-next');
        btnNext.classList.add('disabled');
        btnNext.setAttribute('disabled',true);
        btnNext2 = document.getElementById('btn-next2');
        btnNext2.classList.add('disabled');
        btnNext2.setAttribute('disabled',true);
    } else {
        btnNext = document.getElementById('btn-next');
        btnNext.classList.remove('disabled');
        btnNext.removeAttribute('disabled');
        btnNext2 = document.getElementById('btn-next2');
        btnNext2.classList.remove('disabled');
        btnNext2.removeAttribute('disabled');
    }

    document.getElementById('total_counter').innerHTML = result.total + " messages";

    if(items.total > 0) {
        output = '';
        items.data.forEach(
            obj => {
                detail = JSON.parse(obj.data);
                if(obj.read_at == null) {
                    className = ' unread';
                } else {
                    className = ' ';
                }
                output += `<li class='list-group-item ${className}' data-id='${obj.id}'>
                    <div class='email-checkbox'>
                        <div class='custom-control custom-checkbox'>
                            <input type='checkbox' class='form-check-input' data-checked='email-checkbox' id='${obj.id}'>
                            <label class='form-check-label' for='${obj.id}'></label>
                        </div>
                    </div>
                    <a href='javascript:;' class='email-user bg-blue'>
                        <span class="text-white">${detail.user.charAt(0).toUpperCase()}</span>
                    </a>
                    <div class='email-info' onclick="javascript:showDetail('${obj.id}')" id='list-group-item'>
                        <a href='#' id="detail_link" data-id="${obj.id}">
                            <span class='email-sender'>${detail.user}</span>
                            <span class='email-title'>${detail.subject}</span>
                            <span class='email-desc'>${detail.message}</span>
                            <span class='email-time'>${moment(detail.date).fromNow()}</span>
                        </a>
                    </div>
                </li>`;
            }
        );
    } else {
        output = `<li class="p-15 text-center"><div class="p-20"><i class="fa fa-trash fa-5x text-silver"></i></div> {{__('notifications.folder_is_empty')}}</li>`;
    }
    clearEmailActionButtonStatus();
    $('#notification-content').html(output);

}

function clearEmailActionButtonStatus() {
	$('[data-email-action]').addClass('hide');
    $('[data-checked=email-checkbox]').removeAttr('checked');
    $('.list-email .email-checkbox input[type="checkbox"]').prop('checked', false);
};

function showDetail(id) {
    getNotificationDetail(id);
}

var handleEmailActionButtonStatus = function() {
	if ($('[data-checked=email-checkbox]:checked').length !== 0) {
		$('[data-email-action]').removeClass('hide');
	} else {
		$('[data-email-action]').addClass('hide');
	}
};

var handleEmailCheckboxChecked = function() {
	$(document).on('change', '[data-checked=email-checkbox]', function() {
		var targetLabel = $(this).closest('label');
		var targetEmailList = $(this).closest('li');
		if ($(this).prop('checked')) {
			$(targetLabel).addClass('active');
			$(targetEmailList).addClass('selected');
		} else {
			$(targetLabel).removeClass('active');
			$(targetEmailList).removeClass('selected');
		}
		handleEmailActionButtonStatus();
	});
};

var handleEmailAction = function() {
	$(document).on('click', '[data-email-action]', function() {
		var targetEmailList = '[data-checked="email-checkbox"]:checked';

        console.log('targetEmailList');
        console.log($(targetEmailList));

		if ($(targetEmailList).length !== 0) {
            var action = $(this).attr('data-email-action');
            if(action == 'delete') {
                $(targetEmailList).closest('li').slideToggle(function() {
                    targetEmailListLi = $(targetEmailList).closest('li');
                    var targetIds = new Array();
                    targetEmailListLi.each( function() {
                        targetIds.push($(this).data('id'));
                    });

                    deleteNotifications(targetIds);
                    $(this).remove();

                    handleEmailActionButtonStatus();
                    if ($('.list-email > li').length === 0) {
                        $('.list-email').html('<li class="p-15 text-center"><div class="p-20"><i class="fa fa-trash fa-5x text-silver"></i></div> This folder is empty</li>');
                    }
                });
            } else if (action == 'read') {
                targetEmailListLi = $(targetEmailList).closest('li');
                var targetIds = new Array();
                targetEmailListLi.each( function() {
                    console.log($(this));
                    $(this).removeClass('unread');
                    targetIds.push($(this).data('id'));
                });
                console.log('targetIds');
                    console.log(targetIds);
                markAsReadNotifications(targetIds);
                //clear selections
                $('.list-email .email-checkbox input[type="checkbox"]').prop('checked', false);
                $('#emailSelectAll').prop('checked', false);
            }
		}
	});
};

var handleEmailSelectAll = function () {
	"use strict";
	$(document).on('change', '[data-change=email-select-all]', function() {
		if (!$(this).is(':checked')) {
			$('.list-email .email-checkbox input[type="checkbox"]').prop('checked', false);
		} else {
			$('.list-email .email-checkbox input[type="checkbox"]').prop('checked', true);
		}
		$('.list-email .email-checkbox input[type="checkbox"]').trigger('change');
	});
};

var EmailInbox = function () {
	"use strict";
	return {
		//main function
		init: function () {
            loadNotifications();
			handleEmailCheckboxChecked();
			handleEmailAction();
			handleEmailSelectAll();
		},
        reload: function() {
            loadNotifications();
        }
	};
}();


$(document).ready(function() {
	EmailInbox.init();
    moment.locale('{{ app()->getLocale() }}');
    $('#info-modal' ).on('hide.bs.modal', function() {
        EmailInbox.reload();
        $('[data-notification-action]').remove();
        getToolbarNotification();
    });
    Echo.private(`user.{{ auth()->user()->uuid }}`)
    .listen('.app.frontend', (e) => {
        EmailInbox.reload();
    });

    @can('view backend')
    Echo.private(`user.{{ auth()->user()->uuid }}`)
    .listen('.app.backend', (e) => {
        EmailInbox.reload();
    });
    @endcan
});



</script>
@endpush
