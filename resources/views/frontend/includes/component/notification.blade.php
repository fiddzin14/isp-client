@if(config('main.use_notifications'))
<li class="dropdown">
  <a href="#" data-toggle="dropdown" class="dropdown-toggle f-s-14">
    <i class="fa fa-bell"></i>
    <span id="unread_count"></span>
  </a>
  <div class="dropdown-menu media-list dropdown-menu-right" id="notification_container">
    <div class="dropdown-header">{{ __('notifications.header') }} <span id="all_count"></span>
        <span class="pull-right">
            <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="webpush-check" >
                <label class="form-check-label" for="webpush-check">Push</label>
            </div>
        </span>
    </div>
    <a href="#" class="dropdown-item media" id="notification_empty_container">
      <div class="media-body">
        <p class="text-center">{{ __('notifications.none') }}</p>
      </div>
    </a>
    <div class="dropdown-footer text-center">
    <a href="{{ route('frontend.notification.index')}}">{{ __('notifications.view_more') }}</a>
    </div>
  </div>
</li>

@push('after-scripts')
<script src="/js/frontend/notifications.js"></script>

<script>
    var newMessageSound = new Howl({
    src: ['/sounds/you-have-new-message.mp3']
    });

    // Start WebPush Notification
    var useNativeNotification = false;

    var isPushEnabled= false;
    var isPushAlowed= true;

    window.Laravel = {!! json_encode([
        'user' => Auth::user()->uuid,
        'csrfToken' => csrf_token(),
        'vapidPublicKey' => config('webpush.vapid.public_key')
    ]) !!};


    /**
     * Registering service workers.
     */
    function registerServiceWorker() {
        if (('serviceWorker' in navigator)) {
            //try to register service worker
            navigator.serviceWorker.register('/main_worker.js')
            .then(function(value) {
                console.log('Service workers registration success.');
            });
        } else {
            console.log('Service workers not supported in this browser.')
        }
    }

    /**
     * Subscribe for push notifications.
     */
     function subscribe () {
      navigator.serviceWorker.ready.then(registration => {
        const options = { userVisibleOnly: true }
        const vapidPublicKey = window.Laravel.vapidPublicKey

        if (vapidPublicKey) {
          options.applicationServerKey = this.urlBase64ToUint8Array(vapidPublicKey)
        }

        registration.pushManager.subscribe(options)
          .then(subscription => {
            isPushEnabled = true;
            useNativeNotification = true;
            $('#webpush-check').attr('checked','checked');
            updateSubscription(subscription)
          })
          .catch(e => {

            $('#webpush-check').removeAttr('checked');
            useNativeNotification = false;

            if (Notification.permission === 'denied') {
              $('#webpush-check').attr('disabled','true');
              console.log('Permission for Notifications was denied')
            } else {
              console.log('Unable to subscribe to push.', e)
            }
          })
      })
    }

    /**
     * Unsubscribe from push notifications.
     */
    function unsubscribe () {
      navigator.serviceWorker.ready.then(registration => {
        registration.pushManager.getSubscription().then(subscription => {
          if (!subscription) {
            isPushEnabled = false;
            $('#webpush-check').removeAttr('checked');
            return
          }

          subscription.unsubscribe().then(() => {
            deleteSubscription(subscription)

            isPushEnabled = false;
            $('#webpush-check').removeAttr('checked');
          }).catch(e => {
            console.log('Unsubscription error: ', e)
          })
        }).catch(e => {
          console.log('Error thrown while unsubscribing.', e)
        })
      })
    }

    /**
     * https://github.com/Minishlink/physbook/blob/02a0d5d7ca0d5d2cc6d308a3a9b81244c63b3f14/app/Resources/public/js/app.js#L177
     *
     * @param  {String} base64String
     * @return {Uint8Array}
     */
     function urlBase64ToUint8Array (base64String) {
      const padding = '='.repeat((4 - base64String.length % 4) % 4)
      const base64 = (base64String + padding)
        .replace(/\-/g, '+')
        .replace(/_/g, '/')

      const rawData = window.atob(base64)
      const outputArray = new Uint8Array(rawData.length)

      for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i)
      }

      return outputArray
    }

    /**
     * Send a request to the server to update user's subscription.
     *
     * @param {PushSubscription} subscription
     */
    function updateSubscription (subscription) {
      const key = subscription.getKey('p256dh')
      const token = subscription.getKey('auth')
      const contentEncoding = (PushManager.supportedContentEncodings || ['aesgcm'])[0]

      const data = {
        endpoint: subscription.endpoint,
        publicKey: key ? btoa(String.fromCharCode.apply(null, new Uint8Array(key))) : null,
        authToken: token ? btoa(String.fromCharCode.apply(null, new Uint8Array(token))) : null,
        contentEncoding
      }

      axios.post('/webpush/subscribe', data)
        .then(() => {
            // console.log(data);
        })
    }

    /**
     * Send a requst to the server to delete user's subscription.
     *
     * @param {PushSubscription} subscription
     */
     function deleteSubscription (subscription) {
      axios.post('/webpush/unsubscribe', { endpoint: subscription.endpoint })
        .then(() => {
            //
        })
    }

    //test for Socket.io existence
    if(typeof(io) == 'function') {
        window.Echo = new Echo({
            broadcaster: 'socket.io',
            host: window.location.hostname + ':{{config('main.notification_port')}}'
        });
    }

    //test for Echo existence
    if(typeof Echo == 'object') {
        var socketId = Echo.socketId();

        Echo.private(`user.{{ auth()->user()->uuid }}`)
        .listen('.app.frontend', (e) => {

          if(Number(e.message_unread) < 1) {
            $('#unread_count').removeClass('label');
            $('#unread_count').html('');
          } else {
            $('#unread_count').addClass('label');
            $('#unread_count').html(e.message_unread);
          }

          $('#all_count').html('(' + e.message_count + ')');

          $('#notification_empty_container').hide();

          $('<a href="#" class="dropdown-item media" data-notification-action data-id="'+e.id+'" data-link="'+e.message_link+'" class="dropdown-item media">\
          <div class="media-left">\
          <i class="' + e.message_class_name + ' media-object bg-silver-darker"></i>\
          </div>\
          <div class="media-body notif-unread">\
          <h6 class="media-heading">'+ e.message_title +'</h6>\
          <p>'+ e.message_text +'</p>\
          <div class="text-muted f-s-10">'+ e.message_date+'</div>\
          </div>\
          </a>').insertAfter("#notification_container div:first");

          if(!useNativeNotification) {
            //disable sound on native notification
            newMessageSound.play();
          }

        });

        @can('view backend')
        Echo.private(`user.{{ auth()->user()->uuid }}`)
        .listen('.app.backend', (e) => {

          if(Number(e.message_unread) < 1) {
            $('#unread_count').removeClass('label');
            $('#unread_count').html('');
          } else {
            $('#unread_count').addClass('label');
            $('#unread_count').html(e.message_unread);
          }

          $('#all_count').html('(' + e.message_count + ')');

          $('#notification_empty_container').hide();

          $('[data-notification-action]:last').fadeOut(1000, function(){ $(this).remove();});

          $('<a href="#" class="dropdown-item media" data-notification-action data-id="'+e.id+'" data-link="'+e.message_link+'" class="dropdown-item media">\
          <div class="media-left">\
          <i class="' + e.message_class_name + ' media-object bg-silver-darker"></i>\
          </div>\
          <div class="media-body notif-unread">\
          <h6 class="media-heading">'+ e.message_title +'</h6>\
          <p>'+ e.message_text +'</p>\
          <div class="text-muted f-s-10">'+ e.message_date+'</div>\
          </div>\
          </a>').insertAfter("#notification_container div:first");

          if(!useNativeNotification) {
            //disable sound on native notification
            newMessageSound.play();
          }

        });
        @endcan
    }


   function getToolbarNotification() {
    $.ajax({
        url:      '{{ route('frontend.notification.tbdata') }}',
        type:     'POST',
        dataType: 'html',
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
        result = JSON.parse(data);

        if(Number(result.unread) < 1) {
            $('#unread_count').removeClass('label');
            $('#unread_count').html('');
        } else {
            $('#unread_count').addClass('label');
            $('#unread_count').html(result.unread);
        }

        $('#all_count').html('(' + result.count + ')');

        if(result.data != undefined || result.data != null) {
            //reverse insertions
            var arr=[];
            var count = 0;
            for (var i = result.data.length - 1; i >= 0; i--) {
            arr[count] = result.data[i];
            count++;
            }

            if(result.data.length >= 1) {
            $('#notification_empty_container').hide();
            }

            arr.forEach(e => {
            $('<a href="#" class="dropdown-item media" data-notification-action data-id="'+e.id+'" data-link="'+e.link+'" >\
            <div class="media-left">\
            <i class="' + e.icon + ' media-object bg-silver-darker"></i>\
            </div>\
            <div class="media-body '+e.class_name+'">\
            <h6 class="media-heading">'+ e.subject +'</h6>\
            <p>'+ e.message +'</p>\
            <div class="text-muted f-s-10">'+ e.date+'</div>\
            </div>\
            </a>').insertAfter("#notification_container div:first");
            });
        }
        },
        error: function() {
        console.log('unable to fetch notifications.');
        }
    });
}

$(document).ready(function() {
  getToolbarNotification();

  var notificationModal = $('div#toolbar-notification-modal');

  $(document).on('click', '[data-notification-action]', function() {
    var id = $(this).attr('data-id');
    var action = $(this).attr('data-link');
    $.ajax({
      url:      action,
      type:     'GET',
      dataType: 'html',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(data) {
        $('#toolbar-notification-wrapper').html(data);
        notificationModal.modal('show');
      },
      error: function() {
        return ' ';
      }
    });
  });

  $('#toolbar-notification-modal' ).on('hide.bs.modal', function() {
    $('[data-notification-action]').remove();
    getToolbarNotification();
  });

  //register service worker
  registerServiceWorker();

  //auto subscribe
  subscribe();

  //Toggle Notification
  $('#webpush-check').change(function(event){

    if(($('#webpush-check').attr('checked') == null) || $('#webpush-check').attr('checked') == undefined) {
        subscribe();
    } else {
        unsubscribe();
    }
  });


});

</script>
@endpush
@endif
