@lang('mail.contact.email_body_title')

@lang('validation.attributes.name'): {{ $request->name }}
@lang('validation.attributes.email'): {{ $request->email }}
@lang('validation.attributes.phone'): {{ $request->phone ?? 'N/A' }}
@lang('validation.attributes.subject'): {{ $request->subject ?? 'N/A' }}
@lang('validation.attributes.message'): {{ $request->message }}
