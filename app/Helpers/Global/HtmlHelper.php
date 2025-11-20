<?php

use App\Helpers\General\HtmlHelper;
use App\Helpers\General\UtilityHelper;

if (! function_exists('style')) {
    /**
     * @param       $url
     * @param array $attributes
     * @param null  $secure
     *
     * @return mixed
     */
    function style($url, $attributes = [], $secure = null)
    {
        return resolve(HtmlHelper::class)->style($url, $attributes, $secure);
    }
}

if (! function_exists('script')) {
    /**
     * @param       $url
     * @param array $attributes
     * @param null  $secure
     *
     * @return mixed
     */
    function script($url, $attributes = [], $secure = null)
    {
        return resolve(HtmlHelper::class)->script($url, $attributes, $secure);
    }
}

if (! function_exists('form_cancel')) {
    /**
     * @param        $cancel_to
     * @param        $title
     * @param string $classes
     *
     * @return mixed
     */
    function form_cancel($cancel_to, $title, $classes = 'btn btn-danger btn-sm')
    {
        return resolve(HtmlHelper::class)->formCancel($cancel_to, $title, $classes);
    }
}

if (! function_exists('form_submit')) {
    /**
     * @param        $title
     * @param string $classes
     *
     * @return mixed
     */
    function form_submit($title, $classes = 'btn btn-success btn-sm pull-right')
    {
        return resolve(HtmlHelper::class)->formSubmit($title, $classes);
    }
}

if (! function_exists('current_date')) {
    /**
     * @param        $title
     * @param string $classes
     *
     * @return mixed
     */
    function current_date()
    {
        return resolve(UtilityHelper::class)->getCurrentDate();
    }
}

if (! function_exists('active_class')) {
    /**
     * Get the active class if the condition is not falsy.
     *
     * @param        $condition
     * @param string $activeClass
     * @param string $inactiveClass
     *
     * @return string
     */
    function active_class($condition, $activeClass = 'active', $inactiveClass = '')
    {
        return $condition ? $activeClass : $inactiveClass;
    }
}

if (! function_exists('renderMarkdown')) {
    function renderMarkdown(array $data = null)
    {
        $markdown = new \Illuminate\Mail\Markdown(view(), config('mail.markdown'));

        if (is_array($data)) {
            $result = $markdown->render('vendor.notifications.email', $data);
        }

        return $result;
    }
}

if (! function_exists('renderMarkdownApi')) {
    function renderMarkdownApi(array $data = null)
    {
        $markdown = new \Illuminate\Mail\Markdown(view(), config('mail.markdown'));

        if (is_array($data)) {
            $result = $markdown->render('vendor.notifications.api', $data);
        }

        return $result;
    }
}
