<?php

namespace App\Helpers\Auth;

/**
 * Class Socialite.
 */
class SocialiteHelper
{
    /**
     * List of the accepted third party provider types to login with.
     *
     * @return array
     */
    public function getAcceptedProviders()
    {
        return $this->getSocialLinksAsArray();
    }

    /**
     * Generates social login links based on what is enabled.
     *
     * @return string
     */
    public function getSocialLinksAsArray()
    {
        $socialites = [];

        if (config('services.bitbucket.active')) {
            $socialites[] = 'bitbucket';
        }

        if (config('services.facebook.active')) {
            $socialites[] = 'facebook';
        }

        if (config('services.google.active')) {
            $socialites[] = 'google';
        }

        if (config('services.github.active')) {
            $socialites[] = 'github';
        }

        if (config('services.linkedin.active')) {
            $socialites[] = 'linkedin';
        }

        if (config('services.twitter.active')) {
            $socialites[] = 'twitter';
        }

        return $socialites;
    }

    /**
     * Generates social login links based on what is enabled.
     *
     * @return string
     */
    public function getSocialLinks()
    {
        $socialite_enable = [];
        $socialite_links = '';

        if (config('services.bitbucket.active')) {
            $socialite_enable[] = link_to_route('frontend.auth.social.login', trans('labels.frontend.auth.login_with', ['social_media' => 'Bit Bucket']), 'bitbucket');
        }

        if (config('services.facebook.active')) {
            $socialite_enable[] = link_to_route('frontend.auth.social.login', trans('labels.frontend.auth.login_with', ['social_media' => 'Facebook']), 'facebook');
        }

        if (config('services.google.active')) {
            $socialite_enable[] = link_to_route('frontend.auth.social.login', trans('labels.frontend.auth.login_with', ['social_media' => 'Google']), 'google');
        }

        if (config('services.github.active')) {
            $socialite_enable[] = link_to_route('frontend.auth.social.login', trans('labels.frontend.auth.login_with', ['social_media' => 'Github']), 'github');
        }

        if (config('services.linkedin.active')) {
            $socialite_enable[] = link_to_route('frontend.auth.social.login', trans('labels.frontend.auth.login_with', ['social_media' => 'Linked In']), 'linkedin');
        }

        if (config('services.twitter.active')) {
            $socialite_enable[] = link_to_route('frontend.auth.social.login', trans('labels.frontend.auth.login_with', ['social_media' => 'Twitter']), 'twitter');
        }

        for ($i = 0; $i < count($socialite_enable); $i++) {
            $socialite_links .= ($socialite_links != '' ? '&nbsp;|&nbsp;' : '').$socialite_enable[$i];
        }

        return $socialite_links;
    }
}
