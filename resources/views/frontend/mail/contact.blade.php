<p>@lang('mail.contact.email_body_title')</p>

<p><strong>@lang('validation.attributes.name'):</strong> {{ $request->name }}</p>
<p><strong>@lang('validation.attributes.email'):</strong> {{ $request->email }}</p>
<p><strong>@lang('validation.attributes.phone'):</strong> {{ $request->phone ?? 'N/A' }}</p>
<p><strong>@lang('validation.attributes.subject'):</strong> {{ $request->subject ?? 'N/A' }}</p>
<p><strong>@lang('validation.attributes.message'):</strong> {{ $request->message }}</p>
