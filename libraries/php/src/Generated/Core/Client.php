<?php

namespace Voidhash\Generated\Core;

class Client extends \Voidhash\Generated\Core\Runtime\Client\Client
{
    /**
     * Lists the project's connected ad accounts with their sync status. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdsAccountsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Connects a Meta ad account with a system user token or an Apple Ads account with an API credential. Reconnecting replaces the encrypted credential and resumes syncing. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\ConnectAdAccountBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdAccountJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsCreate(string $projectId, \Voidhash\Generated\Core\Model\ConnectAdAccountBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Disconnects an ad account and deletes its synced campaigns, ad groups, ads and spend. Fails with `not_found` (`ad_account_not_found`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsDelete(string $projectId, string $adAccountId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsDelete($projectId, $adAccountId), $fetch);
    }
    /**
     * Reads one connected ad account. Fails with `not_found` (`ad_account_not_found`). Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdAccountJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsGet(string $projectId, string $adAccountId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsGet($projectId, $adAccountId), $fetch);
    }
    /**
     * Checks a Meta token or Apple Ads API credential and lists the ad accounts it can read, suggested ones first, marking those this project already connected. The token is used for these reads only and not stored; connect accounts with `POST /ads/accounts`. A token without `ads_read` lists no accounts. Fails with `invalid_request` (`ad_account_rejected`) when the platform rejects the token, with `param` set to `accessToken`. Safe to repeat. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\QueryAvailableAdAccountsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsQueryAvailableBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsQueryAvailableUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsQueryAvailableForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsQueryAvailableNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsQueryAvailableInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AvailableAdAccountsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsQueryAvailable(string $projectId, \Voidhash\Generated\Core\Model\QueryAvailableAdAccountsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsQueryAvailable($projectId, $requestBody), $fetch);
    }
    /**
     * Reads whether the account's ads can be created and changed through Voidhash, what new ads use unless a request says otherwise, and the daily budget limit. Fails with `not_found` (`ad_account_not_found`). Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsGetManagementSettings(string $projectId, string $adAccountId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsGetManagementSettings($projectId, $adAccountId), $fetch);
    }
    /**
     * Changes what new ads of the account use unless a request says otherwise, and the daily budget limit. Ads that exist stay as they are. Anyone who manages the project's ads can lower the limit; only a person can raise it, in Studio. Fails with `permission_denied` (`permission_denied`) for the CLI, a secret key, a bot or an AI agent that raises it. Fails with `invalid_request` (`invalid_ad_settings`) for an id, name, limit or URL parameters that cannot be used, where `message` says what to change, and `not_found` (`ad_account_not_found`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAdManagementSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsUpdateManagementSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsUpdateManagementSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsUpdateManagementSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsUpdateManagementSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsUpdateManagementSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsUpdateManagementSettings(string $projectId, string $adAccountId, \Voidhash\Generated\Core\Model\UpdateAdManagementSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsUpdateManagementSettings($projectId, $adAccountId, $requestBody), $fetch);
    }
    /**
     * Turns on creating and changing the account's ads through Voidhash, with the daily budget limit every budget set through it is held within, once the platform confirms that the account's token may manage ads. Turning it on again sets the limit. Only a person can, in Studio: the limit is there to catch a script's or an agent's mistake. Fails with `permission_denied` (`permission_denied`) for the CLI, a secret key, a bot or an AI agent. Fails with `invalid_request` (`invalid_ad_settings`) for a limit that cannot be used, `not_found` (`ad_account_not_found`), `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, where `message` says which permissions it lacks and how to connect the account again, `invalid_request` (`ad_platform_rejected`) when the platform refuses the check, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param \Voidhash\Generated\Core\Model\ActivateAdManagementBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsActivateManagement(string $projectId, string $adAccountId, \Voidhash\Generated\Core\Model\ActivateAdManagementBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsActivateManagement($projectId, $adAccountId, $requestBody), $fetch);
    }
    /**
     * Turns off creating and changing the account's ads through Voidhash. Its ads keep running as they are, and its settings are kept. Fails with `not_found` (`ad_account_not_found`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeactivateManagementBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeactivateManagementUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeactivateManagementForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeactivateManagementNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsDeactivateManagementInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsDeactivateManagement(string $projectId, string $adAccountId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsDeactivateManagement($projectId, $adAccountId), $fetch);
    }
    /**
     * Reads, live from the platform, what there is to choose from when creating ads of the account: its Pages, Instagram accounts, datasets and custom audiences, the smallest daily budget it takes and its EU transparency names. Fails with `not_found` (`ad_account_not_found`), `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`ad_platform_rejected`) when the platform refuses, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementOptionsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementOptionsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementOptionsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementOptionsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementOptionsConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementOptionsInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementOptionsServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdManagementOptionsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsGetManagementOptions(string $projectId, string $adAccountId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsGetManagementOptions($projectId, $adAccountId), $fetch);
    }
    /**
     * Registers an image of the project's asset library with the ad account, so a new creative can show it. Registering the same image again answers the same one, so it is safe to repeat. Reading the asset needs `project:files:read`. Fails with `not_found` (`ad_account_not_found`), `not_found` (`asset_not_found`), `invalid_request` (`invalid_ad_request`) for anything but a JPEG or PNG of up to 30 MB, `conflict` (`ad_management_disabled`) while managing ads is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`ad_platform_rejected`) when the platform refuses the image, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param \Voidhash\Generated\Core\Model\CreateAdImageBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdImageJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adAccountsCreateImage(string $projectId, string $adAccountId, \Voidhash\Generated\Core\Model\CreateAdImageBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAccountsCreateImage($projectId, $adAccountId, $requestBody), $fetch);
    }
    /**
     * Computes up to 20 of the built-in insights (revenue, MRR, churn, trials, persons, retention and more) over a time range, each with an optional filter, breakdown and granularity. Each result carries the caller's `key` and the absolute time range it covered. A monetary insight reports in the organization's reporting currency (USD until one is chosen in its settings), names it in `summary.currency`, and gives its amounts in integer minor units of it, such as cents. A secret key reports its own environment's events and revenue; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`unknown_insight`, `unsupported_filter`, `unsupported_breakdown`, `invalid_time_range` or `invalid_report_request`) with a message saying what to change.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\InsightsReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportInsightsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportInsightsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportInsightsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportInsightsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportInsightsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\InsightsReportResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportInsights(string $projectId, \Voidhash\Generated\Core\Model\InsightsReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportInsights($projectId, $requestBody), $fetch);
    }
    /**
     * Computes up to 20 of the built-in charts over a time range: revenue, subscribers, trials, churn, audience, flows, acquisition, web, app, locations, push and data health. Each result carries the caller's `key`, the absolute range it covered and a `shape` saying how to read it: `series`, `table`, `funnel`, `cohorts`, `curves`, `histogram`, `heatmap`, `flow`, `stats`, `points`, `markers` or `options`. Money is in integer minor units of `currency`, the organization's reporting currency. A chart reads only the filters and options that apply to it. A secret key reports its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`invalid_report_request` or `invalid_time_range`) with a message saying what to change.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\ChartsReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportChartsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportChartsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportChartsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportChartsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportChartsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ChartsReportResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportCharts(string $projectId, \Voidhash\Generated\Core\Model\ChartsReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportCharts($projectId, $requestBody), $fetch);
    }
    /**
     * Measures up to 20 metrics over a time range, each narrowed by filters and split into groups: MRR, revenue, or the count or unique people of one of your events, by store, product, billing period, plan, a person's trait (grouped into `bins` when it is a number) or an event property. MRR and revenue count what the built-in charts count, so a split's groups add up to its `total`. A trait or plan is taken as it stood at the time: when an event or charge happened, or at the end of each period for MRR. Rows without a value form the `$unknown` group. When a query reads a trait, a group of fewer than five people is summed under `$other`, and a result narrowed below five people is withheld. Money is in integer minor units of `currency`, the organization's reporting currency. A secret key reports its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`invalid_report_request` or `invalid_time_range`) with a message saying what to change.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\MetricsReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\MetricsReportResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportMetrics(string $projectId, \Voidhash\Generated\Core\Model\MetricsReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportMetrics($projectId, $requestBody), $fetch);
    }
    /**
     * Lists who is behind one point of a metric query's result: the people (or, for `unique_groups`, the groups) whose rows made that bucket's value, of the total or of one group of the split, read by the same query, filters and split as the point. People are listed with the events they sent in the bucket (`unique_sessions`: their sessions; `property`: the statistic of their numbers; active people: their events in the window), revenue with what each paid net of refunds, and MRR with each person's MRR at the bucket's end, money in integer minor units of `currency`. A count of people or groups has as many actors as its value, and what adds up sums to it. A cumulative query's point reads from the range's start. Pages run by `value`, most first, then by key; `total` counts the point's actors. People need the `project:persons:read` permission as well as `project:analytics:read`; groups need analytics read alone. Fails with `invalid_request` (`invalid_report_request` or `invalid_time_range`) with a message saying what to change, such as a `bucketStart` that is not one of the result's buckets.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\MetricActorsReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricActorsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricActorsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricActorsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricActorsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportMetricActorsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\MetricActorsReportResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportMetricActors(string $projectId, \Voidhash\Generated\Core\Model\MetricActorsReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportMetricActors($projectId, $requestBody), $fetch);
    }
    /**
     * Groups the people a network, campaign, ad set or ad brought in, or people by the surface they signed up on (web, iOS or Android), and reports what Voidhash measured for them on the web and in apps: visits, signups, measured app installs, trials, payers, revenue and refunds in one currency, the funnel by surface, where payers converted and the project's revenue coverage by credited touch. A signup is credited to the person's last touch with an ad network before it within the attribution window (the project's, unless `attributionWindowDays` overrides it), else to their last touch of any kind in that time, or to a touch up to an hour after it; a signup without one is unattributed. The person is acquired on that touch's day and their later revenue stays with it. People count from the earliest of signing up and first paying or starting a trial, so someone who buys and creates an account later stays with the touch before the purchase; other anonymous visitors count only as visits. Revenue counts once on the person an identify merge keeps, wherever they pay, and only production revenue counts by default. Money is in integer minor units of `currency`, such as cents.
     *
     * People a touch reached only after they had signed up, such as customers reached by retargeting, are reported only as `returningPeople`, `returningPayers` and `returningRevenue`, which are never part of other revenue. `selfReported` lists what at least 2 unattributed people answered in the `$acquisition_source` person trait. Fails with `invalid_request` (`invalid_report_request`) for a request over the size limits or in a currency without exchange rates for the period, with a message saying what to change, and `invalid_request` (`invalid_time_range`) for a bad range.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AcquisitionReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AcquisitionReportResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportAcquisition(string $projectId, \Voidhash\Generated\Core\Model\AcquisitionReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportAcquisition($projectId, $requestBody), $fetch);
    }
    /**
     * Weekly cohorts of the people a touch acquired, by acquisition date (the day of the touch credited with each signup, within the attribution window), grouped by surface, network, campaign or ad set: cumulative signups, payers and revenue by day 0, 1, 3, 7, 14, 30, 60, 90, 180, 365 and 730 after each person's touch, each `complete` or still `maturing`, with projections of the net revenue still to come. Money is in integer minor units of `currency`. Fails with `invalid_request` (`invalid_report_request` or `invalid_time_range`) and a message saying what to change.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AcquisitionCohortsReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionCohortsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionCohortsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionCohortsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionCohortsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportAcquisitionCohortsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AcquisitionCohortsResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportAcquisitionCohorts(string $projectId, \Voidhash\Generated\Core\Model\AcquisitionCohortsReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportAcquisitionCohorts($projectId, $requestBody), $fetch);
    }
    /**
     * What links and ads earned by bringing back people who already had the app, by link or by campaign. A link opened in an app installed at least an hour before starts a window (30 days unless the app's attribution settings say otherwise), and the trials and purchases the person starts while it runs are credited to it. When someone opens several links, the last one opened before a purchase gets it. A purchase after a subscription expired counts, renewals the store makes on its own don't, and a credited trial's first payment counts whenever it comes. Refunds come off the purchase they refund.
     *
     * This is a result of its own: it never changes what an install is credited to, and the same purchase may also count for the campaign that brought the person's install, so never add the two. People who refused ad attribution are not in it. Money is in integer minor units of `currency`, such as cents. Fails with `invalid_request` (`invalid_report_request` or `invalid_time_range`) and a message saying what to change.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\ReengagementReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportReengagementBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportReengagementUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportReengagementForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportReengagementNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportReengagementInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReengagementReportResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportReengagement(string $projectId, \Voidhash\Generated\Core\Model\ReengagementReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportReengagement($projectId, $requestBody), $fetch);
    }
    /**
     * What measuring the project's ads relies on, from the last seven days: hosts with web page views, the iOS and Android SDKs and versions that reported events, and how many app users were first identified or touched on the web. Takes no options.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportTrackingHealthBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportTrackingHealthUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportTrackingHealthForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportTrackingHealthNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportTrackingHealthInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\TrackingHealthResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportTrackingHealth(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportTrackingHealth($projectId), $fetch);
    }
    /**
     * Who is here now: the people who opened or returned to the project's apps (`$app_opened`, `$app_became_active`), and the people who viewed one of its web pages (`$pageview`), within the last `windowMinutes`. Someone on both counts once in each. `locations` places people in whole degrees of latitude and longitude, the coarseness of a region; `users` also counts people whose events carry no location, so it can exceed the sum of `locations`. Reads production events unless the credential names another environment, as for insights. On a self-hosted server, these events count only after they are turned on in the project's ingest policy. Takes no options.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportLiveUsersBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportLiveUsersUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportLiveUsersForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportLiveUsersNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsReportLiveUsersInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LiveUsersResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsReportLiveUsers(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsReportLiveUsers($projectId), $fetch);
    }
    /**
     * Lists the project's alerts, each with how it stood at its latest hourly check. Fails with `invalid_request` (`invalid_cursor`) for a cursor from another list.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAnalyticsAlertsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAlertsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAlertsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates an alert, first checked at the next quarter past the hour. Fails with `invalid_request` (`invalid_analytics_alert`) for a rule that could not run, or a project already at 25 alerts.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAnalyticsAlertBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsAlertJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAlertsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAnalyticsAlertBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAlertsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes an alert and ends any open notice of it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $alertId The alert's id, `alert_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAlertsDelete(string $projectId, string $alertId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAlertsDelete($projectId, $alertId), $fetch);
    }
    /**
     * Reads one alert. Fails with `not_found` (`analytics_alert_not_found`) when the project has no such alert.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $alertId The alert's id, `alert_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsAlertJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAlertsGet(string $projectId, string $alertId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAlertsGet($projectId, $alertId), $fetch);
    }
    /**
     * Changes an alert. Changing what it watches, or turning it on or off, starts it over at `pending` and ends any open notice; a new name does not. Its `kind` cannot change.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $alertId The alert's id, `alert_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAnalyticsAlertBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAlertsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsAlertJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAlertsUpdate(string $projectId, string $alertId, \Voidhash\Generated\Core\Model\UpdateAnalyticsAlertBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAlertsUpdate($projectId, $alertId, $requestBody), $fetch);
    }
    /**
     * Lists the project's annotations, the latest day first. A project's secret key is told who wrote each by `createdBy` and a bot's or a key's name, but no person's name. Fails with `invalid_request` (`invalid_analytics_annotation`) for a `from` after `to`. Fails with `invalid_request` (`invalid_cursor`) for a cursor from another list.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "from"?: string, //Only annotations on this day, `YYYY-MM-DD`, or later.
     *    "to"?: string, //Only annotations on this day, `YYYY-MM-DD`, or earlier; on or after `from`.
     *    "search"?: string, //Only annotations whose title or description contains these words, in any case.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAnalyticsAnnotationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAnnotationsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAnnotationsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Puts a note on a day of the project's charts, credited to the person or bot calling. A project's secret key is no one: its note has a null `createdBy`, and `authorName` names the key. Fails with `invalid_request` (`invalid_analytics_annotation`) for a day the calendar doesn't have, or a project already at 1,000 annotations.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAnalyticsAnnotationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsAnnotationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAnnotationsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAnalyticsAnnotationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAnnotationsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes an annotation from every chart, for good. Fails with `permission_denied` when a bot deletes one.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $annotationId The annotation's id, `annot_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAnnotationsDelete(string $projectId, string $annotationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAnnotationsDelete($projectId, $annotationId), $fetch);
    }
    /**
     * Reads one annotation. Fails with `not_found` (`analytics_annotation_not_found`) when the project has no such annotation.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $annotationId The annotation's id, `annot_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsAnnotationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAnnotationsGet(string $projectId, string $annotationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAnnotationsGet($projectId, $annotationId), $fetch);
    }
    /**
     * Changes what an annotation says or the day it is on; its author stays who wrote it, whoever changes it. A field left out keeps its value, and null takes away a time or a description. Fails with `permission_denied` when a bot changes an annotation it didn't write.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $annotationId The annotation's id, `annot_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAnalyticsAnnotationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsAnnotationsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsAnnotationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsAnnotationsUpdate(string $projectId, string $annotationId, \Voidhash\Generated\Core\Model\UpdateAnalyticsAnnotationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsAnnotationsUpdate($projectId, $annotationId, $requestBody), $fetch);
    }
    /**
     * Lists the project's cohorts, most recently changed first. A dynamic cohort's `memberCount` is null here; read it alone to count its people. Fails with `invalid_request` (`invalid_cursor`) for a cursor from another list.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAnalyticsCohortsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a cohort: a static one with its first people, or a dynamic one with its definition. Fails with `invalid_request` (`invalid_analytics_cohort`) for a definition that can't run, such as one naming a cohort of another project or naming cohorts in a circle, or people who aren't current people of the project.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAnalyticsCohortBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsCreateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsCohortJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAnalyticsCohortBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Works out who a dynamic cohort's definition holds now, without saving it: how many people, and the first of them. Fails with `invalid_request` (`invalid_analytics_cohort`) for a definition that can't run.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\EvaluateAnalyticsCohortBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsEvaluateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsEvaluateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsEvaluateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsEvaluateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsEvaluateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsEvaluateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsCohortEvaluationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsEvaluate(string $projectId, \Voidhash\Generated\Core\Model\EvaluateAnalyticsCohortBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsEvaluate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a cohort. Insights, charts and automations that name it no longer can; a dynamic cohort that names it fails until it is changed.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $cohortId The cohort's id, `an_cohort_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsDeleteInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsDeleteServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsDelete(string $projectId, string $cohortId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsDelete($projectId, $cohortId), $fetch);
    }
    /**
     * Reads one cohort, with how many people it holds now. Fails with `not_found` (`analytics_cohort_not_found`) when the project has no such cohort.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $cohortId The cohort's id, `an_cohort_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsGetInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsGetServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsCohortJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsGet(string $projectId, string $cohortId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsGet($projectId, $cohortId), $fetch);
    }
    /**
     * Renames a cohort, changes its description, or gives a dynamic cohort a new definition. A static cohort's people change with `addPeople` and `removePerson`. Its kind never changes.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $cohortId The cohort's id, `an_cohort_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAnalyticsCohortBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsUpdateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsUpdateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsCohortJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsUpdate(string $projectId, string $cohortId, \Voidhash\Generated\Core\Model\UpdateAnalyticsCohortBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsUpdate($projectId, $cohortId, $requestBody), $fetch);
    }
    /**
     * Lists the people a cohort holds now, newest first: a static cohort's people, or whoever matches a dynamic cohort's definition. Needs `project:persons:read` as well. Fails with `invalid_request` (`invalid_analytics_cohort`) for a dynamic cohort whose definition can't run, such as one naming a cohort since deleted, or a cursor from another list.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $cohortId The cohort's id, `an_cohort_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "search"?: string, //Only people whose name, email or distinct id contains this, ignoring case.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListPeopleBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListPeopleUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListPeopleForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListPeopleNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListPeopleInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsListPeopleServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAnalyticsCohortsCohortIdPeopleGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsListPeople(string $projectId, string $cohortId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsListPeople($projectId, $cohortId, $queryParameters), $fetch);
    }
    /**
     * Adds people to a static cohort, by person id, distinct id or email; people already in it stay as they are. Identifiers no current person of the project has are returned in `unresolved`. Fails with `invalid_request` (`invalid_analytics_cohort`) for a dynamic cohort.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $cohortId The cohort's id, `an_cohort_...`.
     * @param \Voidhash\Generated\Core\Model\AddAnalyticsCohortPeopleBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsAddPeopleBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsAddPeopleUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsAddPeopleForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsAddPeopleNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsAddPeopleInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsAddPeopleServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AddAnalyticsCohortPeopleResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsAddPeople(string $projectId, string $cohortId, \Voidhash\Generated\Core\Model\AddAnalyticsCohortPeopleBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsAddPeople($projectId, $cohortId, $requestBody), $fetch);
    }
    /**
     * Takes a person out of a static cohort; a person who isn't in it changes nothing. Fails with `invalid_request` (`invalid_analytics_cohort`) for a dynamic cohort.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $cohortId The cohort's id, `an_cohort_...`.
     * @param string $personId The person's id, `person_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsRemovePersonBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsRemovePersonUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsRemovePersonForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsRemovePersonNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsRemovePersonInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsCohortsRemovePersonServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsCohortsRemovePerson(string $projectId, string $cohortId, string $personId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsCohortsRemovePerson($projectId, $cohortId, $personId), $fetch);
    }
    /**
     * Lists the project's group types, in the order events first named them. A project has at most 5.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAnalyticsGroupTypesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsGroupTypesList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsGroupTypesList($projectId, $queryParameters), $fetch);
    }
    /**
     * Names a group type as Studio shows it, such as `Team` and `Teams` for `company`. Its key never changes. Fails with `not_found` (`analytics_group_type_not_found`) when the project has no such group type.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $groupTypeId The group type's id, `an_group_type_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAnalyticsGroupTypeBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesUpdateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupTypesUpdateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsGroupTypeJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsGroupTypesUpdate(string $projectId, string $groupTypeId, \Voidhash\Generated\Core\Model\UpdateAnalyticsGroupTypeBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsGroupTypesUpdate($projectId, $groupTypeId, $requestBody), $fetch);
    }
    /**
     * Lists one group type's groups, most recently seen first; `key` finds one group by the key events name it with. Fails with `invalid_request` (`invalid_cursor`) for a cursor from another list.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "groupType": string, //The group type whose groups to list, by its key, such as `organization`.
     *    "key"?: string, //Only the group with this key; the page then holds at most one.
     *    "search"?: string, //Only groups whose key or `name` property contains this, ignoring case.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAnalyticsGroupsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsGroupsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsGroupsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Deletes a group and its properties. Its events stay, still naming its key.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $groupId The group's id, `an_group_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsDeleteInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsDeleteServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsGroupsDelete(string $projectId, string $groupId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsGroupsDelete($projectId, $groupId), $fetch);
    }
    /**
     * Reads one group with its current properties. Fails with `not_found` (`analytics_group_not_found`) when the project has no such group.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $groupId The group's id, `an_group_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsGetInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsGetServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsGroupJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsGroupsGet(string $projectId, string $groupId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsGroupsGet($projectId, $groupId), $fetch);
    }
    /**
     * Sets, sets once or removes a group's properties, as a `$groupidentify` event does, so a server can keep what it knows, such as an organization's plan and seats, on the group. Values are flat: text, numbers and booleans.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $groupId The group's id, `an_group_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAnalyticsGroupBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsUpdateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsUpdateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AnalyticsGroupJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsGroupsUpdate(string $projectId, string $groupId, \Voidhash\Generated\Core\Model\UpdateAnalyticsGroupBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsGroupsUpdate($projectId, $groupId, $requestBody), $fetch);
    }
    /**
     * Lists the people who sent events naming the group in the last `days` days, most active first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $groupId The group's id, `an_group_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "days"?: int, //The days, ending now, whose events tie people to the group, 1 to 365. Defaults to 30.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListPeopleBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListPeopleUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListPeopleForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListPeopleNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListPeopleInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AnalyticsGroupsListPeopleServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAnalyticsGroupsGroupIdPeopleGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function analyticsGroupsListPeople(string $projectId, string $groupId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AnalyticsGroupsListPeople($projectId, $groupId, $queryParameters), $fetch);
    }
    /**
     * Lists the errors that happened in the last `days` days, the latest first unless `sort` asks otherwise. `version` and `platform` narrow what is counted as well as what is listed. A secret key reads its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`invalid_error_issue`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "status"?: string, //Only errors with this status; every one without it.
     *    "sort"?: string, //What comes first: the latest (`last_seen`, the default), the most frequent (`occurrences`) or the ones most people had (`people`).
     *    "version"?: string, //Only what happened in this app version, such as `2.4.0`.
     *    "platform"?: string, //Only what happened on this platform, such as `ios`, `android` or `web`.
     *    "days"?: int, //How many days to read, ending today in UTC, from 1 to 90. Defaults to 14.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdErrorsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function errorIssuesList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ErrorIssuesList($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads one error with the stack of its latest occurrence, the versions, devices and systems that had it, and how many of the people affected were in a trial or paying when it happened to them. A secret key reads its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `not_found` (`error_issue_not_found`) when the project has no such error there.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $errorId The error's id, `error_...`.
     * @param array{
     *    "days"?: int, //How many days to read, ending today in UTC, from 1 to 90. Defaults to 14.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ErrorIssueDetail : \Psr\Http\Message\ResponseInterface)
     */
    public function errorIssuesGet(string $projectId, string $errorId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ErrorIssuesGet($projectId, $errorId, $queryParameters), $fetch);
    }
    /**
     * Resolves, ignores or opens an error. A resolved error opens again by itself when an app version newer than the one it was resolved in has it; an ignored one stays ignored. Asking for the status it has changes nothing. Fails with `not_found` (`error_issue_not_found`) when the project has no such error, and `invalid_request` (`invalid_error_issue`) for a `version` without `resolved`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $errorId The error's id, `error_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateErrorIssueBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ErrorIssue : \Psr\Http\Message\ResponseInterface)
     */
    public function errorIssuesUpdate(string $projectId, string $errorId, \Voidhash\Generated\Core\Model\UpdateErrorIssueBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ErrorIssuesUpdate($projectId, $errorId, $requestBody), $fetch);
    }
    /**
     * Lists the times an error happened, latest first, each with its stack, device and person. Of an error that happens very often only a sample is kept; `represents` says how many each stands for. A secret key reads its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `not_found` (`error_issue_not_found`) when the project has no such error there.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $errorId The error's id, `error_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListOccurrencesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListOccurrencesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListOccurrencesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListOccurrencesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListOccurrencesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdErrorsErrorIdOccurrencesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function errorIssuesListOccurrences(string $projectId, string $errorId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ErrorIssuesListOccurrences($projectId, $errorId, $queryParameters), $fetch);
    }
    /**
     * Lists what the person did in the 24 hours before an occurrence, latest first. Empty for an occurrence of nobody known. Fails with `not_found` (`error_issue_not_found`) when the error has no such occurrence, and `invalid_request` (`invalid_error_issue`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $errorId The error's id, `error_...`.
     * @param string $occurrenceId The occurrence's id, as `listOccurrences` answers it.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListTrailBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListTrailUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListTrailForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListTrailNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesListTrailInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdErrorsErrorIdOccurrencesOccurrenceIdTrailGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function errorIssuesListTrail(string $projectId, string $errorId, string $occurrenceId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ErrorIssuesListTrail($projectId, $errorId, $occurrenceId, $queryParameters), $fetch);
    }
    /**
     * Lists the symbols uploaded to the project, newest first. `kind` and `appVersion` narrow the list. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "kind"?: string, //Only files of this kind: `javascript`, `apple` or `android`.
     *    "appVersion"?: string, //Only files of this app version, such as `2.4.0`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SymbolsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdSymbolsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function symbolsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SymbolsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Stores uploaded files once they are checked, and answers what became of each: one that is broken is refused without affecting the others. Only whoever started an upload can finish it, and finishing it again answers the same file. Errors that already happened become readable too. Fails with `conflict` (`symbol_limit_reached`) when the project would hold more symbols than it may, and `unavailable` (`file_storage_unavailable`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateSymbolFilesBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SymbolUploadResults : \Psr\Http\Message\ResponseInterface)
     */
    public function symbolsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateSymbolFilesBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SymbolsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Starts uploading up to 100 files. Each answer is the file as it is stored already, or the request that sends it straight to storage; send those, then create the files from the uploads. The files are the tables `voidhash symbols upload` makes from source maps, dSYMs and R8 mappings, so most people use that command. Fails with `invalid_request` (`invalid_symbol_file`) for a file no stack could be matched with, `conflict` (`symbol_limit_reached`) when the project would hold more symbols than it may, `conflict` (`unfinished_upload_limit_reached`) when too many of its uploads were started and not finished, `rate_limited` (`symbol_upload_rate_limited`), and `unavailable` (`file_storage_unavailable`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateSymbolUploadsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsConflictException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsCreateUploadsServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SymbolUploads : \Psr\Http\Message\ResponseInterface)
     */
    public function symbolsCreateUploads(string $projectId, \Voidhash\Generated\Core\Model\CreateSymbolUploadsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SymbolsCreateUploads($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes symbols. The stacks they translated show again what the build that ran called things. Fails with `not_found` (`symbol_file_not_found`) when the project has no such file.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $symbolFileId The file's id, `sym_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SymbolsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SymbolsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function symbolsDelete(string $projectId, string $symbolFileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SymbolsDelete($projectId, $symbolFileId), $fetch);
    }
    /**
     * Lists the project's keys, publishable first, optionally only one `type`. A secret key's own value is never listed.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "type"?: string, //Only keys of this type: `publishable` or `secret`.
     *    "environment"?: string, //Only keys for this environment: `production` or `test`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApiKeysGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function apiKeysList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ApiKeysList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a secret key, optionally limited to some project permissions and given an expiry. The response is the only time its `rawKey` is shown. A key cannot carry a permission its creator lacks. Only a person signed in to the Voidhash dashboard can do this; a secret key, a CLI key or an MCP client cannot. Fails with `invalid_request` (`expiry_not_in_future`) for an expiry that has passed.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateApiKeyBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiKeyWithRawKeyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function apiKeysCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateApiKeyBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ApiKeysCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a secret key; requests made with it fail from then on. Only a person signed in to the Voidhash dashboard can do this; a secret key, a CLI key or an MCP client cannot. Fails with `invalid_request` (`publishable_key_not_editable`) for a publishable key, which apps already ship with.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $apiKeyId The key's id: `api_sk_...` for a secret key, `api_pk_...` for a publishable key.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function apiKeysDelete(string $projectId, string $apiKeyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ApiKeysDelete($projectId, $apiKeyId), $fetch);
    }
    /**
     * Reads one key. A secret key's own value is never shown.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $apiKeyId The key's id: `api_sk_...` for a secret key, `api_pk_...` for a publishable key.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiKeyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function apiKeysGet(string $projectId, string $apiKeyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ApiKeysGet($projectId, $apiKeyId), $fetch);
    }
    /**
     * Replaces a secret key's project permissions, keeping its secret; `null` gives it full access. The editor must hold every permission the key has before and after the change. Only a person signed in to the Voidhash dashboard can do this; a secret key, a CLI key or an MCP client cannot. Fails with `invalid_request` (`publishable_key_not_editable`) for a publishable key.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $apiKeyId The key's id: `api_sk_...` for a secret key, `api_pk_...` for a publishable key.
     * @param \Voidhash\Generated\Core\Model\UpdateApiKeyBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiKeyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function apiKeysUpdate(string $projectId, string $apiKeyId, \Voidhash\Generated\Core\Model\UpdateApiKeyBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ApiKeysUpdate($projectId, $apiKeyId, $requestBody), $fetch);
    }
    /**
     * Issues a new secret for a secret key, keeping its id, name, permissions and expiry, and returns it in `rawKey`, shown only this once. The previous secret stops working at once, or after `overlapSeconds`. Only a person signed in to the Voidhash dashboard can do this; a secret key, a CLI key or an MCP client cannot. Fails with `invalid_request` (`publishable_key_not_editable`) for a publishable key.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $apiKeyId The key's id: `api_sk_...` for a secret key, `api_pk_...` for a publishable key.
     * @param \Voidhash\Generated\Core\Model\RotateApiKeyBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysRotateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysRotateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysRotateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysRotateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ApiKeysRotateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiKeyWithRawKeyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function apiKeysRotate(string $projectId, string $apiKeyId, \Voidhash\Generated\Core\Model\RotateApiKeyBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ApiKeysRotate($projectId, $apiKeyId, $requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SessionDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SessionDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SessionDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SessionDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function sessionDelete(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SessionDelete(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SessionGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SessionGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SessionGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SessionJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sessionGet(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SessionGet(), $fetch);
    }
    /**
     * Lists the project's credit currencies, oldest first, archived ones included. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsListCurrenciesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListCurrenciesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListCurrenciesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListCurrenciesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListCurrenciesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdCreditCurrenciesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsListCurrencies(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsListCurrencies($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a credit currency. Its code is permanent. Fails with `invalid_request` (`credit_currency_code_invalid`) for a code that is not lowercase letters, digits and underscores, with `conflict` (`credit_currency_code_taken`) when another currency, archived or not, uses the code, and with `conflict` (`credit_currency_limit_reached`) when the project has 50.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateCreditCurrencyBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateCurrencyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateCurrencyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateCurrencyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateCurrencyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateCurrencyConflictException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateCurrencyInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CreditCurrencyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsCreateCurrency(string $projectId, \Voidhash\Generated\Core\Model\CreateCreditCurrencyBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsCreateCurrency($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one credit currency, archived or not. Fails with `not_found` (`credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $creditCurrencyId The currency's id, `cred_cur_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetCurrencyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetCurrencyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetCurrencyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetCurrencyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetCurrencyInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CreditCurrencyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsGetCurrency(string $projectId, string $creditCurrencyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsGetCurrency($projectId, $creditCurrencyId), $fetch);
    }
    /**
     * Renames a credit currency. Its code cannot change. Fails with `not_found` (`credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $creditCurrencyId The currency's id, `cred_cur_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateCreditCurrencyBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CreditCurrencyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsUpdateCurrency(string $projectId, string $creditCurrencyId, \Voidhash\Generated\Core\Model\UpdateCreditCurrencyBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsUpdateCurrency($projectId, $creditCurrencyId, $requestBody), $fetch);
    }
    /**
     * Archives a credit currency: products stop adding it and nobody can be given more. What people have left stays and can be spent. Archiving an archived currency changes nothing. Fails with `not_found` (`credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $creditCurrencyId The currency's id, `cred_cur_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CreditCurrencyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsArchiveCurrency(string $projectId, string $creditCurrencyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsArchiveCurrency($projectId, $creditCurrencyId), $fetch);
    }
    /**
     * Takes an archived credit currency back into use, and products that added it add it again from their next purchase or renewal. Fails with `not_found` (`credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $creditCurrencyId The currency's id, `cred_cur_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsUnarchiveCurrencyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUnarchiveCurrencyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUnarchiveCurrencyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUnarchiveCurrencyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUnarchiveCurrencyInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CreditCurrencyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsUnarchiveCurrency(string $projectId, string $creditCurrencyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsUnarchiveCurrency($projectId, $creditCurrencyId), $fetch);
    }
    /**
     * Reads what a person has left in every currency. Name the person by exactly one of `personId` or `distinctId`. A secret key reads its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`credit_person_required`) with neither, `invalid_request` (`credit_person_ambiguous`) with both, and `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "personId"?: string, //The person's id, `person_...`. Send this or `distinctId`.
     *    "distinctId"?: string, //A distinct id of the person, such as your own user id. Send this or `personId`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetBalancesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetBalancesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetBalancesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetBalancesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsGetBalancesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CreditBalancesJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsGetBalances(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsGetBalances($projectId, $queryParameters), $fetch);
    }
    /**
     * Lists the changes of a person's credits, newest first, including those of persons merged into them. Name the person by exactly one of `personId` or `distinctId`. A secret key lists its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`credit_person_required`) with neither, `invalid_request` (`credit_person_ambiguous`) with both, `invalid_request` (`invalid_cursor`) for a cursor this list did not return, and `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "personId"?: string, //The person's id, `person_...`. Send this or `distinctId`.
     *    "distinctId"?: string, //A distinct id of the person, such as your own user id. Send this or `personId`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsListTransactionsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListTransactionsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListTransactionsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListTransactionsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsListTransactionsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdCreditTransactionsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsListTransactions(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsListTransactions($projectId, $queryParameters), $fetch);
    }
    /**
     * Gives a person credits (positive amounts) or spends them (negative amounts), all currencies together or not at all. When the person has too few of any, nothing changes and the answer has the status `insufficient_balance` and their balances. Credits that expire first are spent first. Name the person by exactly one of `personId` or `distinctId`. A secret key changes credits of its own environment; a person's own credentials change `production`, or `test` with `x-environment: test`. Repeating the request with the same `Idempotency-Key` answers what the first one did; a request that found too few credits is not remembered, so the same key works once the person has more. Fails with `not_found` (`person_not_found`) for an unknown or erased person. Fails with `conflict` (`idempotency_key_reused`) for a key already used for another change, and `conflict` (`credit_currency_archived`) when adding an archived currency. Fails with `invalid_request` (`credit_currency_unknown`) for a currency the project does not have, `invalid_request` (`credit_amount_invalid`) for an amount that is not a whole number other than 0, `invalid_request` (`credit_expiry_invalid`) for an `expiresAt` that has passed or comes with nothing to add, `invalid_request` (`credit_reason_required`) without a reason when using a person's own credentials, `invalid_request` (`credit_environment_required`) with `x-environment: all`, `invalid_request` (`credit_person_required`) when no person is named and `invalid_request` (`credit_person_ambiguous`) when both ids are sent.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateCreditTransactionBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key": string, //Names this change, so sending the request again answers what it did instead of changing the credits again. Use one key per thing you charge or give for, such as the job's id. Keys are kept per project and environment.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionConflictException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CreditTransactionResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function creditsCreateTransaction(string $projectId, \Voidhash\Generated\Core\Model\CreateCreditTransactionBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CreditsCreateTransaction($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Reads whether debug builds can buy through the sandbox.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SandboxSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sandboxGetSettings(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SandboxGetSettings($projectId), $fetch);
    }
    /**
     * Turns sandbox purchasing on or off. Sandbox purchases already made stay.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\UpdateSandboxSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SandboxUpdateSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SandboxUpdateSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SandboxUpdateSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SandboxUpdateSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SandboxUpdateSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SandboxSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sandboxUpdateSettings(string $projectId, \Voidhash\Generated\Core\Model\UpdateSandboxSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SandboxUpdateSettings($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one person's sandbox purchases, subscriptions and the access they grant, including those of persons merged into them. Fails with `not_found` (`person_not_found`) for a person the project does not have.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "personId": string, //The person whose sandbox purchases to read.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetStateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetStateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetStateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetStateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SandboxGetStateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SandboxStateJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sandboxGetState(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SandboxGetState($projectId, $queryParameters), $fetch);
    }
    /**
     * Simulates a store event on a sandbox purchase or subscription: a purchase can be `refund`ed or `revoke`d; a subscription can `expire`, be `revoke`d, `renew` or enter a three-day `grace_period`. The person's access changes at once; webhooks and analytics follow in the background. Repeating an `actionId` applies the action once. Fails with `invalid_request` (`action_not_allowed`) for an action the target does not support, and `not_found` (`sandbox_target_not_found`) for a target that is not a sandbox purchase or subscription of the project.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateSandboxActionBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SandboxCreateActionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SandboxCreateActionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SandboxCreateActionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SandboxCreateActionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SandboxCreateActionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SandboxActionJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sandboxCreateAction(string $projectId, \Voidhash\Generated\Core\Model\CreateSandboxActionBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SandboxCreateAction($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes every sandbox purchase, subscription and the access they granted in the project. Production and store sandbox purchases are untouched.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SandboxDeleteDataBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SandboxDeleteDataUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SandboxDeleteDataForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SandboxDeleteDataNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SandboxDeleteDataInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function sandboxDeleteData(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SandboxDeleteData($projectId), $fetch);
    }
    /**
     * Lists the project's stored events, most recently stored first, optionally only those with a `name`. An event sent late, such as by a device that was offline, is listed from when it was stored, so reading from the first page again finds it; an event delivered again with the same `id` is listed once, at its latest delivery. Events the ingest policy refused are not stored. A secret key lists its own environment's events; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`invalid_cursor`) for a malformed cursor.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "name"?: string, //Only events with this exact name.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\EventsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\EventsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\EventsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\EventsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\EventsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdEventsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function eventsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\EventsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Lists the project's experiments in use, or the archived ones with `isArchived=true`, optionally only those with a `status`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "status"?: string, //Only experiments with this status: `draft`, `running`, `paused` or `concluded`.
     *    "isArchived"?: string, //`true` for only archived experiments; otherwise, the default, only the ones not archived.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdExperimentsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a draft experiment with a control and one other arm at 50% each, and the feature flag that will assign end users to them. Set its arms with `PUT .../variants` and its goal (`primaryMetricEventName`), and who it may enroll (`audience`) if not everyone, with `PATCH` before starting it: the default goal, `purchase_completed`, is an event Voidhash never sends, so an experiment left on it records no conversions.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateExperimentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateExperimentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one experiment, archived or not. Fails with `not_found` (`experiment_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsGet(string $projectId, string $experimentId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsGet($projectId, $experimentId), $fetch);
    }
    /**
     * Renames an experiment or changes its description, hypothesis, metrics, audience or when its feature flags count an end user. Set `primaryMetricEventName` explicitly, such as to `$subscription.created` or `$purchase.completed`: the default, `purchase_completed`, is never sent by Voidhash. Fails with `conflict` (`experiment_metrics_locked`) when changing a metric after it left `draft`; sending the metrics it already has is fine. Fails with `invalid_request` (`invalid_audience`) for an audience that cannot be saved, such as a condition that cannot be read, `newWithinDays` without `new_within_days`, or a cohort that is not a static cohort of the project. Fails with `conflict` (`experiment_audience_locked`) when the experiment has started and the audience changes in anything but a raised `enrollmentPercentage`. Fails with `conflict` (`experiment_concluded` or `experiment_archived`) when changing the audience of a concluded or archived experiment. Sending the audience it already has is fine in any status and leaves it as it is; no audience and everyone at 100% count as the same. Fails with `conflict` (`experiment_flag_exposure_locked`) when changing `flagExposure` after it left `draft`; sending the one it has is fine.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateExperimentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsUpdate(string $projectId, string $experimentId, \Voidhash\Generated\Core\Model\UpdateExperimentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsUpdate($projectId, $experimentId, $requestBody), $fetch);
    }
    /**
     * Archives a draft or concluded experiment; its status stays as it was. Fails with `conflict` (`experiment_in_progress`) while it runs or is paused, because its locations would then show nothing; conclude it first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsArchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsArchive(string $projectId, string $experimentId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsArchive($projectId, $experimentId), $fetch);
    }
    /**
     * Brings an archived experiment back with the status it had.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsUnarchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsUnarchive(string $projectId, string $experimentId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsUnarchive($projectId, $experimentId), $fetch);
    }
    /**
     * Starts a draft experiment, or resumes a paused one: each of its locations starts splitting end users between the arms, and each feature flag it sets takes the value of the end user's arm. Starting a draft records, for each arm at each location, the flow's build deployed to each environment, which the arm keeps whatever is deployed later; resuming keeps what was recorded. Fails with `conflict` (`experiment_already_running`, `experiment_concluded` or `experiment_archived`) when the experiment is running, concluded or archived, and `conflict` (`experiment_not_startable`) when a placed flow has no deployed build or is not made for the location it is placed at, a location runs another experiment, or another running or paused experiment sets one of its flags. Fails with `permission_denied` (`permission_denied`) when the experiment shows flows at locations and the caller may not publish flows (`project:paywalls:publish`), since it decides what those locations show; one that only sets feature flags needs no more than the experiments permission.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsStartBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsStartUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsStartForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsStartNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsStartConflictException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsStartInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsStart(string $projectId, string $experimentId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsStart($projectId, $experimentId), $fetch);
    }
    /**
     * Pauses a running experiment: every end user sees the control arm, and gets its flag values, until it is started again. Fails with `conflict` (`experiment_not_running`) unless it is running. Pausing needs only the experiments permission, also for an experiment that shows flows: the control's flows were published when it started.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsPauseBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsPauseUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsPauseForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsPauseNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsPauseConflictException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsPauseInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsPause(string $projectId, string $experimentId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsPause($projectId, $experimentId), $fetch);
    }
    /**
     * Ends an experiment for good: the winning arm, or the control without one, becomes the flow shown at each of its locations, and each feature flag it set goes on giving that arm's value to everyone the flag's own rules and overrides do not name. Each location then shows its flow as any other showing does: the flow's deployed build by default (`rollOut: live_build`), even when the arm ran another one, which `rolloutDifferences` then lists; with `rollOut: tested_build`, the build the arm ran is first deployed to each environment where it is not the deployed one, which changes the flow everywhere it is shown there. Fails with `conflict` (`experiment_build_not_deployed`) when such a deploy is refused, leaving the experiment running. Fails with `conflict` (`experiment_not_started`) for a draft, `conflict` (`experiment_concluded`) when already concluded, and `invalid_request` (`experiment_variant_not_found`) when the winner is not one of its arms. Fails with `permission_denied` (`permission_denied`) when the experiment shows flows at locations and the caller may not publish flows (`project:paywalls:publish`), since it decides what those locations show; one that only sets feature flags needs no more than the experiments permission.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param \Voidhash\Generated\Core\Model\ConcludeExperimentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsConcludeBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsConcludeUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsConcludeForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsConcludeNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsConcludeConflictException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsConcludeInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsConclude(string $projectId, string $experimentId, \Voidhash\Generated\Core\Model\ConcludeExperimentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsConclude($projectId, $experimentId, $requestBody), $fetch);
    }
    /**
     * Lists the experiment's arms with their weights, the flow each shows at each location and the value each gives the feature flags the experiment sets.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListVariantsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListVariantsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListVariantsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListVariantsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsListVariantsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdExperimentsExperimentIdVariantsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsListVariants(string $projectId, string $experimentId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsListVariants($projectId, $experimentId, $queryParameters), $fetch);
    }
    /**
     * Replaces the experiment's arms, placements and flag values with the ones given and answers all of them. Name an existing arm's `id` to keep it, so end users in it stay there. Exactly one arm is the control and the weights total 100. An arm may show flows, give feature flags a value (`flagValues`), or both; a flag one arm gives a value, every arm must, and it has to be one of the project's own flags, not archived. An arm shows a flow only at a location the flow is made for (`flows.addLocation`); placing one elsewhere is `invalid_variants`. While it is paused, an arm saved with the same flow at a location keeps its build there; one given another flow, or a new location, keeps that flow's deployed build, and the change is recorded in the arm's `buildChanges`. Fails with `invalid_request` (`invalid_variants`, `experiment_variant_not_found`, `flow_not_found`, `location_not_found`), with `conflict` (`experiment_variants_locked`) while it runs (pause it first), and with `conflict` (`experiment_concluded` or `experiment_archived`) once it concluded or is archived: its arms are then the record of what it compared. Fails with `permission_denied` (`permission_denied`) when it is paused and the change gives its control other flows, which its locations then show, and the caller may not publish flows (`project:paywalls:publish`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param \Voidhash\Generated\Core\Model\ReplaceExperimentVariantsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsReplaceVariantsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsReplaceVariantsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsReplaceVariantsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsReplaceVariantsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsReplaceVariantsConflictException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsReplaceVariantsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdExperimentsExperimentIdVariantsPutResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsReplaceVariants(string $projectId, string $experimentId, \Voidhash\Generated\Core\Model\ReplaceExperimentVariantsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsReplaceVariants($projectId, $experimentId, $requestBody), $fetch);
    }
    /**
     * Deploys a build of the flow an arm shows at a location to that arm alone, in one environment or both, while the experiment runs or is paused: the arm shows it from now on, as shipping a fix to one arm needs. Deploying the flow itself never changes an arm, which keeps the build it started with. The build must be a ready build of the same flow that was deployed to each environment named before, normally its deployed build, and fit the location. Deploying the build the arm keeps changes nothing. Recorded in the arm's `buildChanges` and the audit log; results go on counting everyone in the arm. Fails with `not_found` (`experiment_not_found`) when the project has no such experiment, `not_found` (`experiment_variant_not_found`) when the experiment has no such arm, `invalid_request` (`invalid_build`) for a build that does not qualify, naming `locationId` when the arm shows no flow at that location and `buildId` otherwise, `conflict` (`flow_build_withdrawn`) for a withdrawn build, `conflict` (`experiment_not_started`) for a draft, `conflict` (`experiment_concluded` or `experiment_archived`), and `permission_denied` (`permission_denied`) when the caller may not publish flows (`project:paywalls:publish`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param string $variantId The arm's id, `exp_var_...`.
     * @param \Voidhash\Generated\Core\Model\DeployExperimentVariantBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsDeployVariantBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsDeployVariantUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsDeployVariantForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsDeployVariantNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsDeployVariantConflictException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsDeployVariantInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentVariantJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsDeployVariant(string $projectId, string $experimentId, string $variantId, \Voidhash\Generated\Core\Model\DeployExperimentVariantBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsDeployVariant($projectId, $experimentId, $variantId, $requestBody), $fetch);
    }
    /**
     * Reports each arm's exposures, conversions and revenue since the experiment last started, until it concluded. A secret key counts its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `unavailable` (`experiment_results_too_large`) when it has more events than this deployment can count at once.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $experimentId The experiment's id, `exp_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetResultsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetResultsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetResultsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetResultsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetResultsInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ExperimentsGetResultsServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ExperimentResultsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function experimentsGetResults(string $projectId, string $experimentId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ExperimentsGetResults($projectId, $experimentId), $fetch);
    }
    /**
     * Lists the project's flags in use, or the archived ones with `isArchived=true`, optionally only the one with a `key`. Flags owned by experiments are not listed.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "key"?: string, //Only the flag with this key; the page then holds at most one.
     *    "isArchived"?: string, //`true` for only archived flags; otherwise, the default, only the ones not archived.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFeatureFlagsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a flag, switched off and serving nobody in production, with test following production. A `string`, `number` or `json` flag takes `variants` whose values match its type; a `boolean` flag has none. Fails with `invalid_request` (`invalid_variants`) when they do not fit, and with `conflict` (`feature_flag_key_taken`) when another flag, archived or not, uses the key.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateFeatureFlagBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateFeatureFlagBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Evaluates the project's flags in use for one end user, as their app would in an `environment`, and says why each came out as it did. Name the end user by any of `personId`, `distinctId`, `email` or `externalIds`. Fails with `invalid_request` (`identity_required`) without one. Safe to repeat. It changes no flag; as an app's read does, it places the end user in an arm of a running experiment that sets one of the flags, when they are named by `personId` or `distinctId` and are in none yet. Each evaluation also counts them in the experiment's results, once; send `isExposureRecorded: false` to read flags without counting anyone yet, and `isPreview: true` to look at an end user without placing them.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\EvaluateProjectFeatureFlagsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsEvaluateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsEvaluateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsEvaluateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsEvaluateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsEvaluateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagEvaluationsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsEvaluate(string $projectId, \Voidhash\Generated\Core\Model\EvaluateProjectFeatureFlagsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsEvaluate($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one flag, archived or not, including an experiment's flag. Fails with `not_found` (`feature_flag_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsGet(string $projectId, string $featureFlagId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsGet($projectId, $featureFlagId), $fetch);
    }
    /**
     * Changes a flag's key or description. Who gets the flag is set per environment. Fails with `conflict` (`feature_flag_key_taken`) when another flag uses the key, and `conflict` (`feature_flag_managed_by_experiment`) for an experiment's flag.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateFeatureFlagBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsUpdate(string $projectId, string $featureFlagId, \Voidhash\Generated\Core\Model\UpdateFeatureFlagBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsUpdate($projectId, $featureFlagId, $requestBody), $fetch);
    }
    /**
     * Archives a flag: apps stop receiving it and it leaves the flag list, keeping its key. Archiving an archived flag changes nothing. Fails with `conflict` (`feature_flag_managed_by_experiment`) for an experiment's flag.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsArchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsArchive(string $projectId, string $featureFlagId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsArchive($projectId, $featureFlagId), $fetch);
    }
    /**
     * Brings an archived flag back as it was. Fails with `conflict` (`feature_flag_managed_by_experiment`) for an experiment's flag.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUnarchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUnarchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsUnarchive(string $projectId, string $featureFlagId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsUnarchive($projectId, $featureFlagId), $fetch);
    }
    /**
     * Lists the values the flag can evaluate to and the share of traffic each gets.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListVariantsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListVariantsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListVariantsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListVariantsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListVariantsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFeatureFlagsFeatureFlagIdVariantsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsListVariants(string $projectId, string $featureFlagId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsListVariants($projectId, $featureFlagId, $queryParameters), $fetch);
    }
    /**
     * Replaces the flag's variants with the ones given and answers all of them. Name an existing variant's `id` to keep it, so end users in it stay there; variants left out are removed, and traffic splits evenly. Fails with `invalid_request` (`invalid_variants`) when values do not match the flag's type, an `id` is not one of its variants, or an environment still serves or overrides a variant being removed, and with `conflict` (`feature_flag_managed_by_experiment`) for an experiment's flag; set an experiment's arms through the experiment.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param \Voidhash\Generated\Core\Model\ReplaceFeatureFlagVariantsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsReplaceVariantsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsReplaceVariantsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsReplaceVariantsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsReplaceVariantsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsReplaceVariantsConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsReplaceVariantsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFeatureFlagsFeatureFlagIdVariantsPutResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsReplaceVariants(string $projectId, string $featureFlagId, \Voidhash\Generated\Core\Model\ReplaceFeatureFlagVariantsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsReplaceVariants($projectId, $featureFlagId, $requestBody), $fetch);
    }
    /**
     * Removes test's own configuration, so test follows production again. Removing it when test has none changes nothing. Fails with `invalid_request` (`production_environment_required`) for `production`, which a flag always has, and with `conflict` (`feature_flag_managed_by_experiment`) for an experiment's flag.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $environment The environment whose configuration is meant: `production`, or `test`, which a test key reads.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsClearEnvironmentBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsClearEnvironmentUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsClearEnvironmentForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsClearEnvironmentNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsClearEnvironmentConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsClearEnvironmentInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsClearEnvironment(string $projectId, string $featureFlagId, string $environment, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsClearEnvironment($projectId, $featureFlagId, $environment), $fetch);
    }
    /**
     * Replaces who gets the flag in one environment: its switch, overrides, rules and fallthrough, read in that order. Setting `test` gives test a configuration of its own; until then it follows production. An override or a rule can name every member of a static cohort with `identityType` `cohort` and the cohort's id as `identityValue`; a member's own override wins over their cohort's. Fails with `invalid_request` (`invalid_environment`) when a variant named is not one of the flag's, an end user or rule id is listed twice, or a cohort newly named is not a static cohort of the project, and with `conflict` (`feature_flag_managed_by_experiment`) for an experiment's flag.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $environment The environment whose configuration is meant: `production`, or `test`, which a test key reads.
     * @param \Voidhash\Generated\Core\Model\PutFeatureFlagEnvironmentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsSetEnvironmentBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsSetEnvironmentUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsSetEnvironmentForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsSetEnvironmentNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsSetEnvironmentConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsSetEnvironmentInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsSetEnvironment(string $projectId, string $featureFlagId, string $environment, \Voidhash\Generated\Core\Model\PutFeatureFlagEnvironmentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsSetEnvironment($projectId, $featureFlagId, $environment, $requestBody), $fetch);
    }
    /**
     * Lists the end users the flag is fixed on or off for in an `environment`, whatever its rules say. Test's are production's while test follows it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "environment"?: string, //The environment whose overrides are meant: `production`, the default, or `test`. Setting or removing one in `test` gives test a configuration of its own, started from production's.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFeatureFlagsFeatureFlagIdOverridesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsListOverrides(string $projectId, string $featureFlagId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsListOverrides($projectId, $featureFlagId, $queryParameters), $fetch);
    }
    /**
     * Removes one end user's or cohort's override in an `environment`, so the flag evaluates for them as for anyone. Fails with `not_found` (`feature_flag_override_not_found`) when there is none.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $identity The end user, as `{identityType}:{identityValue}` with the value percent-encoded, such as `email:alice@example.com`; or a static cohort, as `cohort:{cohortId}`.
     * @param array{
     *    "environment"?: string, //The environment whose overrides are meant: `production`, the default, or `test`. Setting or removing one in `test` gives test a configuration of its own, started from production's.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsRemoveOverride(string $projectId, string $featureFlagId, string $identity, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsRemoveOverride($projectId, $featureFlagId, $identity, $queryParameters), $fetch);
    }
    /**
     * Fixes the flag on or off for one end user, `{identityType}:{identityValue}` in the path, or for every member of a static cohort, `cohort:{cohortId}`, in an `environment`, optionally in one variant by its `variantKey`, whatever the rules say. Replaces the end user's override there, answering 201 when there was none. In `test` it gives test a configuration of its own, started from production's. Works on an experiment's flag in `production`, to put a tester in an arm. Fails with `invalid_request` (`unknown_variant`) when the flag has no such variant, `invalid_request` (`variant_requires_enabled`) for a variant with `isEnabled: false`, `invalid_request` (`invalid_environment`) for a cohort that is not a static cohort of the project, and `conflict` (`feature_flag_managed_by_experiment`) for an experiment's flag in `test`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $identity The end user, as `{identityType}:{identityValue}` with the value percent-encoded, such as `email:alice@example.com`; or a static cohort, as `cohort:{cohortId}`.
     * @param \Voidhash\Generated\Core\Model\PutFeatureFlagOverrideBodyJsonEncoding $requestBody
     * @param array{
     *    "environment"?: string, //The environment whose overrides are meant: `production`, the default, or `test`. Setting or removing one in `test` gives test a configuration of its own, started from production's.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpsertOverrideBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpsertOverrideUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpsertOverrideForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpsertOverrideNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpsertOverrideConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsUpsertOverrideInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeatureFlagOverrideJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsUpsertOverride(string $projectId, string $featureFlagId, string $identity, \Voidhash\Generated\Core\Model\PutFeatureFlagOverrideBodyJsonEncoding $requestBody, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsUpsertOverride($projectId, $featureFlagId, $identity, $requestBody, $queryParameters), $fetch);
    }
    /**
     * Lists one end user's overrides across the project's flags in use and both environments; name them by `identity`, `{identityType}:{identityValue}`. `cohort:{cohortId}` lists the overrides naming that cohort; a person's list does not include their cohorts' overrides. Test's are listed for flags whose test has a configuration of its own.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "identity": string, //The end user, as `{identityType}:{identityValue}` with the value percent-encoded, such as `email:alice@example.com`; or a static cohort, as `cohort:{cohortId}`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesByIdentityBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesByIdentityUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesByIdentityForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesByIdentityNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsListOverridesByIdentityInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFeatureFlagOverridesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function featureFlagsListOverridesByIdentity(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeatureFlagsListOverridesByIdentity($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads which events the project stores: every built-in (`$`-prefixed) event setting with its default, and the custom events it blocks. Built-in events are stored only once enabled; custom events are stored unless blocked.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\IngestPolicyJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestPolicyGet(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\IngestPolicyGet($projectId), $fetch);
    }
    /**
     * Turns storing a built-in event on or off. Fails with `not_found` (`builtin_event_not_found`) for a `key` that names no built-in event setting.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $key The built-in event setting's key: a built-in event's name, such as `$screen`, or `revenue` for the revenue events.
     * @param \Voidhash\Generated\Core\Model\UpsertBuiltinEventBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertBuiltinEventBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertBuiltinEventUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertBuiltinEventForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertBuiltinEventNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertBuiltinEventInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BuiltinEventSettingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestPolicyUpsertBuiltinEvent(string $projectId, string $key, \Voidhash\Generated\Core\Model\UpsertBuiltinEventBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\IngestPolicyUpsertBuiltinEvent($projectId, $key, $requestBody), $fetch);
    }
    /**
     * Blocks or unblocks storing a custom event, named URL-encoded in the path. Fails with `invalid_request` (`reserved_event_name`) for a blank or `$`-prefixed name; built-in events are turned on and off by their setting instead.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $eventName The custom event's name, URL-encoded. Surrounding spaces are trimmed.
     * @param \Voidhash\Generated\Core\Model\UpsertCustomEventBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertCustomEventBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertCustomEventUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertCustomEventForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertCustomEventNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\IngestPolicyUpsertCustomEventInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CustomEventSettingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestPolicyUpsertCustomEvent(string $projectId, string $eventName, \Voidhash\Generated\Core\Model\UpsertCustomEventBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\IngestPolicyUpsertCustomEvent($projectId, $eventName, $requestBody), $fetch);
    }
    /**
     * Lists the project's push notifications, newest first, optionally only those with one `status` (such as `scheduled`), with how many deliveries succeeded, failed, were skipped, are held or did not go out, and how many devices reported it. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "status"?: string, //Only push notifications in this state, such as `scheduled`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPushNotificationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Sends a push notification to the devices of the persons named by `personIds` and `distinctIds`, or of the people in a cohort, now or at `sendAt`, and answers 202 while the deliveries continue in the background; follow them with `GET .../push-notifications/{pushNotificationId}/deliveries`. Distinct ids that name no person are reported in `unresolvedDistinctIds`, not refused. A send with a `cohortId` or a later `sendAt` answers with `status` `scheduled` and a `deviceCount` of 0, since its people are worked out when it goes out. Fails with `invalid_request` (`recipients_required`) without at least one person or a cohort, and with `invalid_request` (`push_notification_invalid`) for content no device could be sent, such as an image that is not at an `https` address or a message over 4096 bytes: `param` names the field and the message says what to shorten. Devices of a push service the project has not enabled are skipped. The project's topics, limits and quiet hours apply to each person first, unless `isTransactional` is `true`: the answer's `heldCount`, `cappedCount`, `unsubscribedCount` and `droppedCount` say from how many devices they keep it, and `status` is `held` or `not_sent` when nothing goes out now. Fails with `not_found` (`push_topic_not_found`) for a `topicId` the project does not have or has archived, and with `not_found` (`analytics_cohort_not_found`) for a `cohortId` it does not have. Fails with `conflict` (`push_notifications_not_configured`) when the project has no enabled push service. Repeating a send with the same `Idempotency-Key` header returns the first one instead of sending again.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string, //Repeating a send with the same key returns the first send instead of sending again.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationsCreate($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Lists the deliveries of a push notification, one per device, oldest first, optionally only those with one `status` (such as `failed`). Fails with `not_found` (`push_notification_not_found`), and with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $pushNotificationId The push notification's id, `push_send_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "status"?: string, //Only deliveries in this state, such as `failed` or `exhausted`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListDeliveriesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListDeliveriesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListDeliveriesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListDeliveriesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsListDeliveriesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPushNotificationsPushNotificationIdDeliveriesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationsListDeliveries(string $projectId, string $pushNotificationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationsListDeliveries($projectId, $pushNotificationId, $queryParameters), $fetch);
    }
    /**
     * Calls off a push notification that is still `scheduled` and returns it as it is now, `cancelled`; nobody gets it. Fails with `not_found` (`push_notification_not_found`), and with `conflict` (`push_notification_not_scheduled`) once it is being sent, was sent or was cancelled before.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $pushNotificationId The push notification's id, `push_send_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCancelBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCancelUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCancelForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCancelNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCancelConflictException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCancelInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationsCancel(string $projectId, string $pushNotificationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationsCancel($projectId, $pushNotificationId), $fetch);
    }
    /**
     * Lists the organizations the person belongs to, or the one with a `slug`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "slug"?: string, //Only the organization with this slug, if the person belongs to it; the page then holds at most one.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1OrganizationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsList(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsList($queryParameters), $fetch);
    }
    /**
     * Creates an organization with the person as its owner. Its slug is chosen from the name. An app limited to reading cannot create one.
     * @param \Voidhash\Generated\Core\Model\CreateOrganizationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsCreate(\Voidhash\Generated\Core\Model\CreateOrganizationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsCreate($requestBody), $fetch);
    }
    /**
     * Permanently deletes an organization with its projects and everything in them. Needs permission to delete the organization.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsDelete(string $organizationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsDelete($organizationId), $fetch);
    }
    /**
     * Reads one organization.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsGet(string $organizationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsGet($organizationId), $fetch);
    }
    /**
     * Renames an organization. Its slug never changes. Needs permission to update the organization.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateOrganizationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsUpdate(string $organizationId, \Voidhash\Generated\Core\Model\UpdateOrganizationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsUpdate($organizationId, $requestBody), $fetch);
    }
    /**
     * Reads the organization's settings: the currency its insights and ad reports give money in, and the language its bots write in.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsGetSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsGetSettings(string $organizationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsGetSettings($organizationId), $fetch);
    }
    /**
     * Changes the settings in the body; settings left out keep their values. Returns every setting. A reporting currency applies to every report from then on, past ranges included. Fails with `invalid_request` (`unsupported_currency`) for a currency without exchange rates back to 2010. A preferred language applies to a bot's next message. Fails with `invalid_request` (`unsupported_language`) for a language Voidhash doesn't offer. Nothing changes when a setting fails. Needs permission to update the organization.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateOrganizationSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsUpdateSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsUpdateSettings(string $organizationId, \Voidhash\Generated\Core\Model\UpdateOrganizationSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsUpdateSettings($organizationId, $requestBody), $fetch);
    }
    /**
     * Removes the organization's logo. Needs permission to update the organization. Fails with `unavailable` (`file_storage_unavailable`) when file storage cannot be reached.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsRemoveAvatarBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsRemoveAvatarUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsRemoveAvatarForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsRemoveAvatarNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsRemoveAvatarInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsRemoveAvatarServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsRemoveAvatar(string $organizationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsRemoveAvatar($organizationId), $fetch);
    }
    /**
     * Replaces the organization's logo with the image in the body and returns the organization. Fails with `invalid_request` (`invalid_image`) for an image of the wrong type or size, `conflict` (`avatar_busy`) while an earlier upload is still being processed, and `unavailable` (`file_storage_unavailable`) when file storage cannot be reached.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\AvatarImageBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsSetAvatarBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsSetAvatarUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsSetAvatarForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsSetAvatarNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsSetAvatarConflictException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsSetAvatarInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationsSetAvatarServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationsSetAvatar(string $organizationId, \Voidhash\Generated\Core\Model\AvatarImageBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationsSetAvatar($organizationId, $requestBody), $fetch);
    }
    /**
     * Lists the project's payment providers, optionally only one `type`. Stored credentials read as `<stored secret>`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "type"?: string, //Only providers of this type: `app_store`, `google_play`, `stripe` or `payment_source`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPaymentProvidersGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersList($projectId, $queryParameters), $fetch);
    }
    /**
     * Adds a payment provider. A store starts disabled; save its settings and credentials with an update that enables it. A payment source is created with `configuration: { slug }`, which it keeps, and is enabled at once. A project has one provider per store and one payment source per slug. Fails with `conflict` (`payment_provider_exists`) for another. Fails with `invalid_request` (`invalid_payment_provider_configuration`) for invalid settings.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePaymentProviderBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersCreate(string $projectId, \Voidhash\Generated\Core\Model\CreatePaymentProviderBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a payment provider; purchases it recorded keep their history. Fails with `conflict` (`payment_provider_in_use`) while store products are mapped to products: delete those mappings first. Fails with `not_found` (`payment_provider_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersDelete(string $projectId, string $paymentProviderId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersDelete($projectId, $paymentProviderId), $fetch);
    }
    /**
     * Reads one payment provider. Stored credentials read as `<stored secret>`. Fails with `not_found` (`payment_provider_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersGet(string $projectId, string $paymentProviderId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersGet($projectId, $paymentProviderId), $fetch);
    }
    /**
     * Renames, enables or disables a payment provider, or replaces its `configuration`. A credential sent as `<stored secret>` keeps the stored one. Enabling validates the settings and credentials with the store, while a disabled provider saves incomplete settings. Fails with `invalid_request` (`invalid_payment_provider_configuration`) when enabling a provider whose settings or credentials the store refuses. A payment source keeps its slug. Fails with `conflict` (`payment_provider_key_taken`) when another provider of the project is set up for the same app or account. The last update wins.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param \Voidhash\Generated\Core\Model\UpdatePaymentProviderBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersUpdate(string $projectId, string $paymentProviderId, \Voidhash\Generated\Core\Model\UpdatePaymentProviderBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersUpdate($projectId, $paymentProviderId, $requestBody), $fetch);
    }
    /**
     * Sends a signed `describe` request to a payment source's endpoint and returns the operations it implements. Changes nothing. `environment=test` sends a test request to the endpoint test requests go to: the `testEndpoint`, or the `endpoint` of a source without one. By default a production request tests the `endpoint`; production requests never go to the `testEndpoint`. Only a payment source can be tested. Fails with `invalid_request` (`payment_source_required`) for a store. Fails with `conflict` (`payment_source_endpoint_not_configured`) for a source without an endpoint for the environment, `conflict` (`payment_source_endpoint_rejected`) when the endpoint refuses the request, and `unavailable` (`payment_source_endpoint_unavailable` or `payment_source_endpoint_invalid_response`) when it does not answer or answers outside the protocol. The message says what to fix.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param array{
     *    "environment"?: string, //Which endpoint to test: `production`, the default, tests `endpoint`; `test` tests `testEndpoint`, or `endpoint` when there is none.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersTestBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersTestUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersTestForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersTestNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersTestConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersTestInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersTestServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentSourceEndpointDescription : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersTest(string $projectId, string $paymentProviderId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersTest($projectId, $paymentProviderId, $queryParameters), $fetch);
    }
    /**
     * Lists the products the provider sells, read from the store or a payment source's endpoint, with the mappings of each to products. Store products already mapped stay listed after the store removed them. The store's answer is cached until the provider changes; `refresh=true` reads it again. `isUnmapped=true` keeps only the store products without a mapping, `isUnmapped=false` only those with one; map one with `POST .../payment-providers/{paymentProviderId}/products`. Fails with `not_found` (`payment_provider_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "isUnmapped"?: string, //`true` keeps only the store products no product is mapped to, `false` only those with a mapping.
     *    "refresh"?: string, //`true` reads the catalog from the store again instead of the copy cached until the provider changes.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListCatalogBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListCatalogUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListCatalogForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListCatalogNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListCatalogInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPaymentProvidersPaymentProviderIdCatalogGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersListCatalog(string $projectId, string $paymentProviderId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersListCatalog($projectId, $paymentProviderId, $queryParameters), $fetch);
    }
    /**
     * Lists up to 50 store products whose imported purchase events wait for a mapping, most waiting events first. Mapping one to a product applies its events. Fails with `not_found` (`payment_provider_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListUnmappedProductsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListUnmappedProductsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListUnmappedProductsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListUnmappedProductsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersListUnmappedProductsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPaymentProvidersPaymentProviderIdUnmappedProductsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersListUnmappedProducts(string $projectId, string $paymentProviderId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersListUnmappedProducts($projectId, $paymentProviderId, $queryParameters), $fetch);
    }
    /**
     * Checks how completely production payments are recorded: which way each arrived first, whether the providers' notifications still arrive, and which payments have no known buyer, more than one, or came late. Payments count on the day they were made and refunds on the day they were given. Changes nothing. Fails with `invalid_request` (`invalid_report`) for a range over 92 days or a payment provider of another project.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\PaymentCoverageReportBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersReportCoverageBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersReportCoverageUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersReportCoverageForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersReportCoverageNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProvidersReportCoverageInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentCoverageReport : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProvidersReportCoverage(string $projectId, \Voidhash\Generated\Core\Model\PaymentCoverageReportBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProvidersReportCoverage($projectId, $requestBody), $fetch);
    }
    /**
     * Lists the provider's store product mappings, optionally only those of one `productId` or `providerProductKey`, or only current ones (`isActive=true`) or only earlier links (`isActive=false`). Fails with `not_found` (`payment_provider_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "productId"?: string, //Only the mappings to this product.
     *    "providerProductKey"?: string, //Only the mappings of the store product with this key.
     *    "isActive"?: string, //`true` keeps only current links, `false` only earlier links.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPaymentProvidersPaymentProviderIdProductsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsList(string $projectId, string $paymentProviderId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsList($projectId, $paymentProviderId, $queryParameters), $fetch);
    }
    /**
     * Maps a store product, named by `configuration` as the provider's catalog entry shows, to a product. The mapping is active at once, and purchases of the store product, including ones that waited for a mapping, grant the product's perks. A product sells one store product per provider: the first one mapped, until `sell` chooses another. Its other store products there are not offered to new buyers; people who bought them keep their access and their purchases still count for the product. A store product linked to another product needs `isReassignment: true`, which moves its mapping to this product with everything recorded under it, as `move` does; reassigning a store product already mapped to this product updates that mapping. Fails with `invalid_request` (`invalid_product_mapping`) for a store product linked to another product without `isReassignment`, or one that cannot move to this product. Fails with `not_found` (`payment_provider_not_found`, `product_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param \Voidhash\Generated\Core\Model\CreatePaymentProviderProductMappingBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderProductMappingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsCreate(string $projectId, string $paymentProviderId, \Voidhash\Generated\Core\Model\CreatePaymentProviderProductMappingBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsCreate($projectId, $paymentProviderId, $requestBody), $fetch);
    }
    /**
     * Deletes a mapping; purchases of the store product fall back to an earlier link of it, if any. A product sold as it then sells its most recently mapped remaining store product of this provider. Fails with `conflict` (`product_mapping_has_purchases`) for a mapping purchases were recorded under, which cannot be deleted. Fails with `not_found` (`product_mapping_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $mappingId The mapping's id, `pp_prod_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsDelete(string $projectId, string $paymentProviderId, string $mappingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsDelete($projectId, $paymentProviderId, $mappingId), $fetch);
    }
    /**
     * Reads one store product mapping. Fails with `not_found` (`payment_provider_not_found`, `product_mapping_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $mappingId The mapping's id, `pp_prod_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderProductMappingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsGet(string $projectId, string $paymentProviderId, string $mappingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsGet($projectId, $paymentProviderId, $mappingId), $fetch);
    }
    /**
     * Replaces a mapping's `configuration`, such as its offers. Fails with `invalid_request` (`invalid_product_mapping`) when changing the store product of a mapping with purchases, or taking over a store product linked to another product. The last update wins.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $mappingId The mapping's id, `pp_prod_...`.
     * @param \Voidhash\Generated\Core\Model\UpdatePaymentProviderProductMappingBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderProductMappingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsUpdate(string $projectId, string $paymentProviderId, string $mappingId, \Voidhash\Generated\Core\Model\UpdatePaymentProviderProductMappingBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsUpdate($projectId, $paymentProviderId, $mappingId, $requestBody), $fetch);
    }
    /**
     * Links the store product of an earlier link (`isActive: false`) to its product again, so new purchases of it grant the product's perks. The product keeps selling the store product it sells on this provider, if any; otherwise it sells this one. Fails with `conflict` (`store_product_already_mapped`) while the store product is linked to another product: `move` that mapping instead.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $mappingId The mapping's id, `pp_prod_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsActivateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsActivateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsActivateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsActivateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsActivateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsActivateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderProductMappingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsActivate(string $projectId, string $paymentProviderId, string $mappingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsActivate($projectId, $paymentProviderId, $mappingId), $fetch);
    }
    /**
     * Says what `move` would do with the same body, without changing anything: whether it would be refused and why, the subscriptions and purchases that would move, the perks buyers would gain and lose, and what each product would be sold as afterwards. Safe to repeat. Fails with `not_found` (`product_mapping_not_found`, `product_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $mappingId The mapping's id, `pp_prod_...`.
     * @param \Voidhash\Generated\Core\Model\MovePaymentProviderProductMappingBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsExplainMoveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsExplainMoveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsExplainMoveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsExplainMoveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsExplainMoveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderProductMoveExplanationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsExplainMove(string $projectId, string $paymentProviderId, string $mappingId, \Voidhash\Generated\Core\Model\MovePaymentProviderProductMappingBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsExplainMove($projectId, $paymentProviderId, $mappingId, $requestBody), $fetch);
    }
    /**
     * Moves the mapping to another product of the project, keeping its id: the purchases, subscriptions and revenue recorded under the store product move with it, so reports by product change and totals do not. Its buyers get the target product's perks instead of the current product's. The target sells the store product unless it already sells another one of this provider, in which case the moved one is not offered to new buyers; the current product, if it sold this one, then sells its most recently mapped remaining store product. Moving it to the product it already belongs to changes nothing, so a retried move succeeds. `explain-move` shows the impact first. Fails with `invalid_request` (`product_type_mismatch`, `product_duration_mismatch`) for a product of another type or renewal period. Fails with `conflict` (`store_product_already_mapped`) when the target already has an active mapping of the store product, and `conflict` (`target_mapping_has_purchases`) when it has an earlier one with purchases recorded under it. Fails with `conflict` (`revenue_history_not_ready`) for a project whose revenue history has to be prepared before store products can move. Fails with `not_found` (`product_mapping_not_found`, `product_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $mappingId The mapping's id, `pp_prod_...`.
     * @param \Voidhash\Generated\Core\Model\MovePaymentProviderProductMappingBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsMoveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsMoveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsMoveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsMoveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsMoveConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsMoveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderProductMappingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsMove(string $projectId, string $paymentProviderId, string $mappingId, \Voidhash\Generated\Core\Model\MovePaymentProviderProductMappingBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsMove($projectId, $paymentProviderId, $mappingId, $requestBody), $fetch);
    }
    /**
     * Makes the mapping's product sell this store product on this provider: apps are offered it and flows list its offers from then on. The store product it sold before is no longer offered to new buyers; people who bought it keep their access and their purchases still count for the product. Selling the one already sold changes nothing. Fails with `conflict` (`product_mapping_inactive`) for an earlier link: link it to the product again first with `activate`. Fails with `not_found` (`product_mapping_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $mappingId The mapping's id, `pp_prod_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsSellBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsSellUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsSellForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsSellNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsSellConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderProductsSellInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderProductMappingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderProductsSell(string $projectId, string $paymentProviderId, string $mappingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderProductsSell($projectId, $paymentProviderId, $mappingId), $fetch);
    }
    /**
     * Records a charge or refund the payment source took, under the source's own id for it. Idempotent on `externalId`: the same request again returns the recorded transaction; correct a payment with a refund. Fails with `conflict` (`transaction_conflict`) for a different request with the same `externalId`. Fails with `invalid_request` (`invalid_transaction`) for a transaction that cannot be recorded as sent, which records nothing. Only a payment source records purchases. Fails with `not_found` (`payment_provider_not_found`) for an unknown provider, `invalid_request` (`payment_source_required`) for a store, and `conflict` (`payment_source_disabled`) for a disabled source.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $externalId The payment source's own id for the transaction or subscription; to request a refund, the charge's.
     * @param \Voidhash\Generated\Core\Model\RecordPaymentSourceTransactionBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertTransactionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertTransactionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertTransactionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertTransactionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertTransactionConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertTransactionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentSourceTransaction : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentSourcesUpsertTransaction(string $projectId, string $paymentProviderId, string $externalId, \Voidhash\Generated\Core\Model\RecordPaymentSourceTransactionBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentSourcesUpsertTransaction($projectId, $paymentProviderId, $externalId, $requestBody), $fetch);
    }
    /**
     * Asks the source's endpoint to refund a recorded charge, for `amount` or all that is left of it, then records the refund it answers with and returns it, under the source's id for the refund. Fails with `not_found` (`transaction_not_found`) when the charge is not recorded, and with `invalid_request` (`invalid_transaction`) when the refund answered cannot be recorded, which records nothing. Only a payment source records purchases. Fails with `not_found` (`payment_provider_not_found`) for an unknown provider, `invalid_request` (`payment_source_required`) for a store, and `conflict` (`payment_source_disabled`) for a disabled source. Fails with `conflict` (`payment_source_endpoint_not_configured`, `payment_source_endpoint_unsupported` or `payment_source_endpoint_rejected`) when the source's endpoint is not configured, does not support the action or refuses it, and `unavailable` (`payment_source_endpoint_unavailable` or `payment_source_endpoint_invalid_response`) when it does not answer or answers outside the protocol; the message says why.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $externalId The payment source's own id for the transaction or subscription; to request a refund, the charge's.
     * @param \Voidhash\Generated\Core\Model\RefundPaymentSourceTransactionBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesRefundTransactionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesRefundTransactionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesRefundTransactionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesRefundTransactionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesRefundTransactionConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesRefundTransactionInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesRefundTransactionServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentSourceTransaction : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentSourcesRefundTransaction(string $projectId, string $paymentProviderId, string $externalId, \Voidhash\Generated\Core\Model\RefundPaymentSourceTransactionBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentSourcesRefundTransaction($projectId, $paymentProviderId, $externalId, $requestBody), $fetch);
    }
    /**
     * Records the latest state of a subscription the payment source manages, under the source's own id for it. Idempotent on `externalId` and ordered by `updatedAt`: a state older than the recorded one is `superseded` and changes nothing. Fails with `invalid_request` (`invalid_subscription`) for a state that cannot be recorded as sent. Only a payment source records purchases. Fails with `not_found` (`payment_provider_not_found`) for an unknown provider, `invalid_request` (`payment_source_required`) for a store, and `conflict` (`payment_source_disabled`) for a disabled source.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $externalId The payment source's own id for the transaction or subscription; to request a refund, the charge's.
     * @param \Voidhash\Generated\Core\Model\RecordPaymentSourceSubscriptionBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertSubscriptionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertSubscriptionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertSubscriptionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertSubscriptionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertSubscriptionConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesUpsertSubscriptionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentSourceSubscription : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentSourcesUpsertSubscription(string $projectId, string $paymentProviderId, string $externalId, \Voidhash\Generated\Core\Model\RecordPaymentSourceSubscriptionBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentSourcesUpsertSubscription($projectId, $paymentProviderId, $externalId, $requestBody), $fetch);
    }
    /**
     * Asks the source's endpoint to cancel a subscription, at the end of the paid period unless `isImmediate` is `true`, then records the state it answers with like a reported one. Fails with `invalid_request` (`invalid_subscription`) for a state that cannot be recorded. Only a payment source records purchases. Fails with `not_found` (`payment_provider_not_found`) for an unknown provider, `invalid_request` (`payment_source_required`) for a store, and `conflict` (`payment_source_disabled`) for a disabled source. Fails with `conflict` (`payment_source_endpoint_not_configured`, `payment_source_endpoint_unsupported` or `payment_source_endpoint_rejected`) when the source's endpoint is not configured, does not support the action or refuses it, and `unavailable` (`payment_source_endpoint_unavailable` or `payment_source_endpoint_invalid_response`) when it does not answer or answers outside the protocol; the message says why.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $externalId The payment source's own id for the transaction or subscription; to request a refund, the charge's.
     * @param \Voidhash\Generated\Core\Model\CancelPaymentSourceSubscriptionBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesCancelSubscriptionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesCancelSubscriptionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesCancelSubscriptionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesCancelSubscriptionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesCancelSubscriptionConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesCancelSubscriptionInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\PaymentSourcesCancelSubscriptionServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentSourceSubscription : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentSourcesCancelSubscription(string $projectId, string $paymentProviderId, string $externalId, \Voidhash\Generated\Core\Model\CancelPaymentSourceSubscriptionBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentSourcesCancelSubscription($projectId, $paymentProviderId, $externalId, $requestBody), $fetch);
    }
    /**
     * Lists the project's locations, newest first, with what each shows now, and what it shows apps using a test key when that differs: all of them, only archived ones (`isArchived=true`) or only the others (`isArchived=false`), or the one with a `slug`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "isArchived"?: string, //`true` for only archived locations, `false` for only the others; omitted, both are listed.
     *    "slug"?: string, //Only the location with this slug; the page then holds at most one.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdLocationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a location showing nothing. Apps ask for it by its slug, which cannot change afterwards. Fails with `conflict` (`location_slug_taken`) when the slug is in use, and `conflict` (`location_limit_reached`) when the project already has 500 locations that are not archived.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateLocationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateLocationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one location, archived or not, with what it shows now, and what it shows apps using a test key when that differs. Fails with `not_found` (`location_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsGet(string $projectId, string $locationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsGet($projectId, $locationId), $fetch);
    }
    /**
     * Changes a location's name or description; `description: null` clears it. The slug cannot change, because apps ask for the location by it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateLocationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsUpdate(string $projectId, string $locationId, \Voidhash\Generated\Core\Model\UpdateLocationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsUpdate($projectId, $locationId, $requestBody), $fetch);
    }
    /**
     * Sets what an app provides at the location: the inputs it passes to a flow, the outputs and outcomes it reads back and the app actions it handles. Send every part, including the ones the interface has already. Changes only add, so app versions already released keep working: a part can be added or marked `deprecated`, never removed or given another type. Every flow made for the location follows the new interface at once; `affectedFlows` says which designs still use a part the change deprecated, and where, which blocks their release until changed. Each change moves the interface to its next `revision`; setting the interface it already has changes nothing. Fails with `invalid_request` (`location_interface_invalid`) when a part is removed, retyped or badly named, saying which, and with `conflict` (`location_interface_changed`) when the interface changed since it was read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param \Voidhash\Generated\Core\Model\SetLocationInterfaceBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetInterfaceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetInterfaceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetInterfaceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetInterfaceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetInterfaceConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetInterfaceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationInterfaceSet : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsSetInterface(string $projectId, string $locationId, \Voidhash\Generated\Core\Model\SetLocationInterfaceBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsSetInterface($projectId, $locationId, $requestBody), $fetch);
    }
    /**
     * Archives a location and ends what it shows in both environments, so apps asking for it get no flow. Archiving an archived location changes nothing. Fails with `conflict` (`location_test_running`) while a running A/B test holds the location: pause or conclude the test first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsArchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsArchive(string $projectId, string $locationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsArchive($projectId, $locationId), $fetch);
    }
    /**
     * Ends the location's placement, so apps asking for it get no flow. With `environment=test` it ends test's own showing instead, so apps using a test key get what production shows again. Clearing an environment that has no showing changes nothing. Fails with `conflict` (`location_test_running`) while a running A/B test holds the location there: pause the test first (`experiments.pause`), which shows everyone its control arm, then clear it; resuming the test takes the location over again.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param array{
     *    "environment"?: string, //The environment whose showing is meant: `production`, the default, or `test`, which only apps using a test key see. Test follows production until it is given a showing of its own, and clearing test's goes back to following production.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsClearShowingBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsClearShowingUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsClearShowingForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsClearShowingNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsClearShowingConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsClearShowingInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsClearShowing(string $projectId, string $locationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsClearShowing($projectId, $locationId, $queryParameters), $fetch);
    }
    /**
     * Places a flow at the location: from now on, end users see its deployed build there. This ends the location's previous placement, a paused experiment's included. With `environment=test` only apps using a test key see it, and production keeps what it shows; until a location has a test showing, test keys get production's. Placing the flow the environment already shows changes nothing. Fails with `not_found` (`flow_not_found`) when the project has no such flow, and with `conflict` (`flow_not_deployed`) when the flow has no deployed build, `conflict` (`flow_interface_mismatch`) when its deployed flow asks more of the app than the location's interface offers, `conflict` (`location_archived`) when the location is archived, or `conflict` (`location_test_running`) while an experiment runs there: pause it first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param \Voidhash\Generated\Core\Model\SetLocationShowingBodyJsonEncoding $requestBody
     * @param array{
     *    "environment"?: string, //The environment whose showing is meant: `production`, the default, or `test`, which only apps using a test key see. Test follows production until it is given a showing of its own, and clearing test's goes back to following production.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetShowingBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetShowingUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetShowingForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetShowingNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetShowingConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsSetShowingInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationShowingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsSetShowing(string $projectId, string $locationId, \Voidhash\Generated\Core\Model\SetLocationShowingBodyJsonEncoding $requestBody, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsSetShowing($projectId, $locationId, $requestBody, $queryParameters), $fetch);
    }
    /**
     * Lists what the location has shown in either environment, most recently started first: one entry for each flow build or experiment it showed, where and when. An environment's current one, if any, has a null `endedAt`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsListShowingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListShowingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListShowingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListShowingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListShowingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdLocationsLocationIdShowingsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsListShowings(string $projectId, string $locationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsListShowings($projectId, $locationId, $queryParameters), $fetch);
    }
    /**
     * Reads what the location answers a new anonymous person in production, in the shape the SDK's `resolvePaywall` returns, for an app at `interfaceRevision`: what it shows everyone, never a pin or rule, and the control arm of an A/B test there, running or paused. It is what an app ships to show when it cannot reach Voidhash. It names the build the location shows, or the earlier build resolve serves instead to an app at an older revision, or while the build shown is withdrawn (`withdrawnBuild` names it then). The build is chosen for an SDK that shows every build; `requirements` says what an app's SDK needs to show it. A test key gets the same answer as a production key: production's. Fails with `conflict` (`location_archived`) for an archived location, `conflict` (`location_shows_nothing`) when the location shows nothing, `conflict` (`flow_release_withdrawn`) when its build is withdrawn and no earlier build can be served instead, and `conflict` (`flow_interface_revision_unsupported`) when no build of it can be shown by an app at that revision.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param array{
     *    "interfaceRevision"?: int, //The revision of the location's interface the app presents it at, as its SDK reports it: the one in `flowRevisions` or the generated types. Defaults to 0, an app that names none.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetDefaultAnswerBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetDefaultAnswerUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetDefaultAnswerForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetDefaultAnswerNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetDefaultAnswerConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsGetDefaultAnswerInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationDefaultAnswerJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsGetDefaultAnswer(string $projectId, string $locationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsGetDefaultAnswer($projectId, $locationId, $queryParameters), $fetch);
    }
    /**
     * Lists the end users pinned to a flow at the location, newest first: each is shown their pin's flow whatever the location shows everyone else. Both environments unless `environment` names one.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "environment"?: string, //Only the pins of one environment: `production` or `test`. Omitted, both are listed.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsListPinsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListPinsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListPinsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListPinsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListPinsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdLocationsLocationIdPinsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsListPins(string $projectId, string $locationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsListPins($projectId, $locationId, $queryParameters), $fetch);
    }
    /**
     * Removes one end user's pin in an `environment`, so they see what the location shows everyone else again. Fails with `not_found` (`location_pin_not_found`) when there is none.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param string $identity The end user, as `{identityType}:{identityValue}` with the value percent-encoded, such as `email:alice@example.com`. The type is `person_id`, `distinct_id` or `email`.
     * @param array{
     *    "environment"?: string, //The environment the pin is for: `production`, the default, which answers every app, or `test`, which answers apps using a test key only and wins there.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsRemovePinBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsRemovePinUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsRemovePinForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsRemovePinNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsRemovePinInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsRemovePin(string $projectId, string $locationId, string $identity, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsRemovePin($projectId, $locationId, $identity, $queryParameters), $fetch);
    }
    /**
     * Pins one end user, `{identityType}:{identityValue}` in the path, to a flow at the location: they see its deployed build there whatever the location shows everyone else, and are outside an A/B test running there. Replaces the end user's pin in that `environment`, answering 201 when there was none. A `production` pin answers every app; a `test` pin answers apps using a test key only and wins there. A pin shows only where the location shows something in that environment. Fails with `invalid_request` (`invalid_identity`) for an identity that is blank or longer than 255 characters, `not_found` (`flow_not_found`) when the project has no such flow, and `conflict` (`flow_not_deployed`) when the flow has no deployed build, `conflict` (`flow_interface_mismatch`) when its deployed flow asks more of the app than the location's interface offers, `conflict` (`location_archived`) when the location is archived, or `conflict` (`location_pin_limit`) when the location already holds 200 pins.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param string $identity The end user, as `{identityType}:{identityValue}` with the value percent-encoded, such as `email:alice@example.com`. The type is `person_id`, `distinct_id` or `email`.
     * @param \Voidhash\Generated\Core\Model\PutLocationPinBodyJsonEncoding $requestBody
     * @param array{
     *    "environment"?: string, //The environment the pin is for: `production`, the default, which answers every app, or `test`, which answers apps using a test key only and wins there.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpsertPinBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpsertPinUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpsertPinForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpsertPinNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpsertPinConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsUpsertPinInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationPinJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsUpsertPin(string $projectId, string $locationId, string $identity, \Voidhash\Generated\Core\Model\PutLocationPinBodyJsonEncoding $requestBody, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsUpsertPin($projectId, $locationId, $identity, $requestBody, $queryParameters), $fetch);
    }
    /**
     * Lists the location's rules in the order they are read: each shows the end users all its conditions hold for another flow than the location shows everyone else. Both environments unless `environment` names one.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "environment"?: string, //Only the rules of one environment: `production` or `test`. Omitted, both are listed, production's first.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsListRulesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListRulesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListRulesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListRulesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsListRulesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdLocationsLocationIdRulesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsListRules(string $projectId, string $locationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsListRules($projectId, $locationId, $queryParameters), $fetch);
    }
    /**
     * Replaces the rules of the location in one `environment`, in the order given; an empty list removes them. The first rule whose conditions all hold for an end user and their app shows them its flow's deployed build, in place of what the location shows everyone else, and keeps them out of an A/B test running there. Conditions are those of a feature flag's rule. Pins are read before rules. A `production` rule answers every app; a `test` rule answers apps using a test key only and is read first there. A rule shows only where the location shows something in that environment. Fails with `invalid_request` (`invalid_rules`) for a rule without conditions or with one that can't be read, `not_found` (`flow_not_found`) when the project has no such flow, and `conflict` (`flow_not_deployed`) when a flow has no deployed build, `conflict` (`flow_interface_mismatch`) when a flow's deployed flow asks more of the app than the location's interface offers, or `conflict` (`location_archived`) when the location is archived.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param \Voidhash\Generated\Core\Model\ReplaceLocationRulesBodyJsonEncoding $requestBody
     * @param array{
     *    "environment"?: string, //The environment whose rules are replaced: `production`, the default, whose rules answer every app, or `test`, whose rules answer apps using a test key only and are read first there.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\LocationsReplaceRulesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\LocationsReplaceRulesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\LocationsReplaceRulesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\LocationsReplaceRulesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\LocationsReplaceRulesConflictException
     * @throws \Voidhash\Generated\Core\Exception\LocationsReplaceRulesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\LocationRulesJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function locationsReplaceRules(string $projectId, string $locationId, \Voidhash\Generated\Core\Model\ReplaceLocationRulesBodyJsonEncoding $requestBody, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\LocationsReplaceRules($projectId, $locationId, $requestBody, $queryParameters), $fetch);
    }
    /**
     * Lists the project's flows, newest first: all of them, only archived ones (`isArchived=true`) or only the others (`isArchived=false`), or the one with a `slug`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "isArchived"?: string, //`true` for only archived flows, `false` for only the others; omitted, both are listed.
     *    "slug"?: string, //Only the flow with this slug; the page then holds at most one.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFlowsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a flow whose design is one empty screen, or a copy of a `template` from `flow_templates.list`, selling the project's products chosen in `templateProducts` and linking to the addresses in `templateLinks`. Either way it is made for no location and has no builds. The slug cannot change afterwards. Fails with `conflict` (`flow_slug_taken`) when the slug is in use, and `invalid_request` (`flow_template_not_found`) when there is no such template, and `invalid_request` (`flow_template_choice_invalid`) when `templateProducts` or `templateLinks` names a product or link the template does not have, a product that is not the project's, or an address that is not a web page's, and `conflict` (`flow_limit_reached`) when the project already holds 1,000 flows, archived ones included.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateFlowBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateFlowBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a flow for good, archived or not, with its builds. This cannot be undone. Fails with `conflict` (`flow_in_use`) while a location shows the flow, a location's rule or pin names it, or an A/B test that is not concluded or archived places it, for production or test keys; the message names each place, and `listUses` lists them beforehand. Archive it to keep it instead: archiving keeps every location working.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsDelete(string $projectId, string $flowId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsDelete($projectId, $flowId), $fetch);
    }
    /**
     * Reads one flow, archived or not. Fails with `not_found` (`flow_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsGet(string $projectId, string $flowId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsGet($projectId, $flowId), $fetch);
    }
    /**
     * Updates a flow's name or hard paywall setting. The slug is fixed. Edit the design, including link addresses, in Studio or with the MCP tool `edit_flow`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateFlowBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsUpdate(string $projectId, string $flowId, \Voidhash\Generated\Core\Model\UpdateFlowBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsUpdate($projectId, $flowId, $requestBody), $fetch);
    }
    /**
     * Creates a flow in the same project whose design is a copy of this flow's current one: every screen, layer, component, variable, logic, translation and setting. The copy is made for the same locations and uses the same images, fonts, components and products, which belong to the project. It has no builds, and no location shows it, so nobody sees it until a build of it is deployed and shown. Named after the flow with "copy" and a free slug unless `name` and `slug` are given. Archived flows can be duplicated too; the copy is not archived. Fails with `conflict` (`flow_slug_taken`) when the `slug` given is in use, and `conflict` (`flow_limit_reached`) when the project already holds 1,000 flows.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param \Voidhash\Generated\Core\Model\DuplicateFlowBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsDuplicateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDuplicateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDuplicateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDuplicateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDuplicateConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDuplicateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsDuplicate(string $projectId, string $flowId, \Voidhash\Generated\Core\Model\DuplicateFlowBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsDuplicate($projectId, $flowId, $requestBody), $fetch);
    }
    /**
     * Lists where the flow is in use: each location that shows it, each location whose rules or pinned people name it, for production or test keys, and each A/B test that is not concluded or archived and places it. A flow with any use cannot be deleted; empty when it can.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsListUsesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListUsesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListUsesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListUsesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListUsesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFlowsFlowIdUsesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsListUses(string $projectId, string $flowId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsListUses($projectId, $flowId, $queryParameters), $fetch);
    }
    /**
     * Archives a flow. Locations showing it keep showing its deployed build, and `unarchive` restores it. Archiving an archived flow changes nothing.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsArchive(string $projectId, string $flowId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsArchive($projectId, $flowId), $fetch);
    }
    /**
     * Restores an archived flow. Unarchiving a flow that is not archived changes nothing.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsUnarchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsUnarchive(string $projectId, string $flowId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsUnarchive($projectId, $flowId), $fetch);
    }
    /**
     * Lists the flow's 50 most recent builds, newest first, whatever their status. The one deployed to production has `isDeployed: true`, and the one apps using a test key are shown `isDeployedInTest: true`. `isWithdrawn=true` lists every withdrawn build instead, however old.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "isWithdrawn"?: string, //`true` for every withdrawn build of the flow, however old; `false` for the others among its 50 most recent; omitted, its 50 most recent builds.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsListBuildsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListBuildsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListBuildsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListBuildsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListBuildsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFlowsFlowIdBuildsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsListBuilds(string $projectId, string $flowId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsListBuilds($projectId, $flowId, $queryParameters), $fetch);
    }
    /**
     * Starts building the flow's current design in the background and answers 202 with the build `building`; read it with `getBuild` until it is `ready` or `failed`, then deploy it. The build compiles what the flow may exchange with apps as its locations give it now, and is `failed` at once, with what to change, while two of its locations conflict. Fails with `conflict` (`flow_document_changed`) when the design has changed since the `documentVersion` given; nothing is built then. A person or a project secret key with permission to edit flows can start a build; the build records which. Deploying it takes permission to publish flows. A project may start 120 builds an hour, and all projects of an organization 600 together. Fails with `rate_limited` (`flow_build_rate_limited`) past that, with a `Retry-After` header in seconds, and with `conflict` (`flow_build_limit_reached`) once the flow was built 10,000 times; a duplicate of it can be built.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param \Voidhash\Generated\Core\Model\CreateFlowBuildBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBuildBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBuildUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBuildForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBuildNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBuildConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBuildTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\FlowsCreateBuildInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowBuildJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsCreateBuild(string $projectId, string $flowId, \Voidhash\Generated\Core\Model\CreateFlowBuildBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsCreateBuild($projectId, $flowId, $requestBody), $fetch);
    }
    /**
     * Reads one build of the flow. Fails with `not_found` (`flow_build_not_found`) when the flow has no such build.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $buildId The build's id, `pw_build_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowBuildJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsGetBuild(string $projectId, string $flowId, string $buildId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsGetBuild($projectId, $flowId, $buildId), $fetch);
    }
    /**
     * Deploys a ready build to both production and test: every location showing the flow shows it from now on, to every app, and deploying an older build rolls back to it. Test follows production again afterwards. To deploy to one environment only, use `setEnvironment`. Fails with `conflict` (`flow_build_not_ready`) while the build is `building` or after it `failed`, `conflict` (`flow_build_withdrawn`) when its package has been withdrawn and `conflict` (`flow_interface_mismatch`) when it does not fit a location where it would be shown.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $buildId The build's id, `pw_build_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowBuildJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsDeployBuild(string $projectId, string $flowId, string $buildId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsDeployBuild($projectId, $flowId, $buildId), $fetch);
    }
    /**
     * Says what withdrawing a ready build changes, before `withdrawBuild`, or for a withdrawn build what it changed: each location whose showing, rules or pins serve it to production or test keys while it is deployed there, and each arm of a running or paused A/B test that keeps it, with the build each serves apps instead (`servedBuildNumber`), or null when they are shown no flow there. Arms are left out when the credential cannot read experiments. A build `building` or `failed` was never served, so it lists no place. Fails with `not_found` (`flow_build_not_found`) when the flow has no such build.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $buildId The build's id, `pw_build_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildWithdrawalBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildWithdrawalUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildWithdrawalForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildWithdrawalNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsGetBuildWithdrawalInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowBuildWithdrawalJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsGetBuildWithdrawal(string $projectId, string $flowId, string $buildId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsGetBuildWithdrawal($projectId, $flowId, $buildId), $fetch);
    }
    /**
     * Permanently withdraws a ready build's package in production and test. Locations and test arms serve an eligible earlier build or no flow. Use `getBuildWithdrawal` to check the impact. Apps receive the withdrawn package hash so they can refuse cached copies. To ship a fix, change the package and deploy a new build with a different digest. Repeating a withdrawal changes nothing. Requires permission to publish flows and records the withdrawal in the audit log. Fails with `conflict` (`flow_build_not_ready`) for a build in progress or a failed build, or `conflict` (`flow_withdrawal_limit`) after 100 withdrawn builds.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $buildId The build's id, `pw_build_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsWithdrawBuildBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsWithdrawBuildUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsWithdrawBuildForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsWithdrawBuildNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsWithdrawBuildConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsWithdrawBuildInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowBuildJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsWithdrawBuild(string $projectId, string $flowId, string $buildId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsWithdrawBuild($projectId, $flowId, $buildId), $fetch);
    }
    /**
     * Deploys a ready build to one environment: every location showing the flow shows it there from now on, and the other environment keeps its build. Setting `test` lets a build be tried with a test key before end users get it; setting `production` with the build `test` has promotes it, and test follows production again. Test follows production until a build is set for test alone, and again once it is given production's build; while it has a build of its own, setting `production` leaves it in place. Setting an older build rolls that environment back to it. Setting the build the environment has already changes nothing, so repeating the request is safe. Answers the deployed build, and takes permission to publish flows in either environment. Fails with `not_found` (`flow_not_found`) when the project has no such flow, `not_found` (`flow_build_not_found`) when the flow has no such build, `conflict` (`flow_build_not_ready`) while the build is `building` or after it `failed`, `conflict` (`flow_build_withdrawn`) when its package has been withdrawn and `conflict` (`flow_interface_mismatch`) when it does not fit a location where it would be shown.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $environment The environment to deploy to: `production`, which apps using a production key are shown, or `test`, which only apps using a test key are shown.
     * @param \Voidhash\Generated\Core\Model\SetFlowEnvironmentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsSetEnvironmentBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsSetEnvironmentUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsSetEnvironmentForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsSetEnvironmentNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsSetEnvironmentConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsSetEnvironmentInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowBuildJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsSetEnvironment(string $projectId, string $flowId, string $environment, \Voidhash\Generated\Core\Model\SetFlowEnvironmentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsSetEnvironment($projectId, $flowId, $environment, $requestBody), $fetch);
    }
    /**
     * Lists the locations the flow is made for, in order. A flow is shown, placed by an A/B test, pinned or matched by a rule only at one of them, and what it may exchange with apps comes from their interfaces: every input and output any of them declares, and only the outcomes and app actions all of them declare. Each location lists its `conflicts` with the others, which make a build of the flow fail until fixed.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsListLocationsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListLocationsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListLocationsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListLocationsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsListLocationsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFlowsFlowIdLocationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsListLocations(string $projectId, string $flowId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsListLocations($projectId, $flowId, $queryParameters), $fetch);
    }
    /**
     * Stops making the flow for a location; removing one it is not made for changes nothing. Fails with `conflict` (`location_in_use`) while the flow is shown, placed by an A/B test, pinned or matched by a rule there, and `conflict` (`location_required`) while the flow's design uses something only that location provides: an input it reads or an output it writes that no other of its locations declares, or, for its last location, an app action it calls or an outcome it ends with; the message says what to change. A flow made for no location exchanges nothing with apps.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsRemoveLocationBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsRemoveLocationUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsRemoveLocationForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsRemoveLocationNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsRemoveLocationConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsRemoveLocationInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsRemoveLocation(string $projectId, string $flowId, string $locationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsRemoveLocation($projectId, $flowId, $locationId), $fetch);
    }
    /**
     * Makes the flow for a location, after the others, answering 201; adding one it is already made for answers 200 and changes nothing. Fails with `not_found` (`location_not_found`) when the project has no such location or it is archived, and `conflict` (`location_incompatible`) when the location conflicts with one the flow is already made for (an input or output both declare with another type or default, or an app action both declare with other arguments or reply), or lacks an app action, outcome, input or output the flow's design uses; the message says what to change on which location.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $locationId The location's id, `pw_loc_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowsAddLocationBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsAddLocationUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsAddLocationForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsAddLocationNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsAddLocationConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsAddLocationInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FlowSupportedLocationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function flowsAddLocation(string $projectId, string $flowId, string $locationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowsAddLocation($projectId, $flowId, $locationId), $fetch);
    }
    /**
     * Lists the templates a new flow can start from (`template` of `flows.create`). Each names the product slugs its design sells.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FlowTemplatesListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowTemplatesListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowTemplatesListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowTemplatesListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowTemplatesListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFlowTemplatesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function flowTemplatesList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FlowTemplatesList($projectId, $queryParameters), $fetch);
    }
    /**
     * Lists the project's perks, or the one with a `slug`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "slug"?: string, //Only the perk with this slug; the page then holds at most one.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PerksListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PerksListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PerksListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PerksListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PerksListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPerksGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function perksList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PerksList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a perk. Fails with `conflict` (`perk_slug_taken`) when the slug is in use.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePerkBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PerksCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PerksCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PerksCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PerksCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PerksCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PerksCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PerkJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function perksCreate(string $projectId, \Voidhash\Generated\Core\Model\CreatePerkBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PerksCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a perk. Every product stops granting it, and everyone who holds it loses it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $perkId The perk's id, `perk_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PerksDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PerksDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PerksDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PerksDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PerksDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function perksDelete(string $projectId, string $perkId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PerksDelete($projectId, $perkId), $fetch);
    }
    /**
     * Reads one perk.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $perkId The perk's id, `perk_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PerksGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PerksGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PerksGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PerksGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PerksGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PerkJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function perksGet(string $projectId, string $perkId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PerksGet($projectId, $perkId), $fetch);
    }
    /**
     * Renames a perk or changes its slug. Fails with `conflict` (`perk_slug_taken`) when another perk in the project uses the slug.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $perkId The perk's id, `perk_...`.
     * @param \Voidhash\Generated\Core\Model\UpdatePerkBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PerksUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PerksUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PerksUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PerksUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PerksUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PerksUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PerkJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function perksUpdate(string $projectId, string $perkId, \Voidhash\Generated\Core\Model\UpdatePerkBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PerksUpdate($projectId, $perkId, $requestBody), $fetch);
    }
    /**
     * Lists the project's persons, newest first, optionally only the one with a `distinctId` or those with an `email`. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "distinctId"?: string, //Only the person with this distinct id; the page then holds at most one.
     *    "email"?: string, //Only persons with this email address, matched without regard to case.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a person for a distinct id. When a person already has the distinct id, writes the given email and name onto them and returns them instead of creating another.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePersonBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreatePersonBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one person. The id of a person merged into another reads the person they were merged into. Fails with `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsGet(string $projectId, string $personId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsGet($projectId, $personId), $fetch);
    }
    /**
     * Changes a person's email, name or traits. The newest write of a trait in `traits` wins; a trait in `setOnce` is kept only when the person has none yet. `operations` change traits by what they hold: they add to numbers, add to and remove from lists, and remove traits, all of them or none. Fails with `not_found` (`person_not_found`) for an unknown or erased person, `invalid_request` (`operations_refused`) for `operations` that break a limit, are sent with another field or do not fit what the person holds, such as adding to a number where they have text, and `conflict` (`operation_id_reused`) for an `operationId` already used for another person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param \Voidhash\Generated\Core\Model\UpdatePersonBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PersonsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsUpdate(string $projectId, string $personId, \Voidhash\Generated\Core\Model\UpdatePersonBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsUpdate($projectId, $personId, $requestBody), $fetch);
    }
    /**
     * Lists the perks the person can use now, one per perk, including the access of persons merged into them. Each entry names the subscription or purchase that gives the access and when it ends; apps that check a perk through the SDKs see the same access. A secret key counts its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsListEntitlementsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListEntitlementsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListEntitlementsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListEntitlementsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListEntitlementsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonsPersonIdEntitlementsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personsListEntitlements(string $projectId, string $personId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsListEntitlements($projectId, $personId, $queryParameters), $fetch);
    }
    /**
     * Lists the person's one-time purchases, newest first, including those of persons merged into them. A secret key includes its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPurchasesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPurchasesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPurchasesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPurchasesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPurchasesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonsPersonIdPurchasesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personsListPurchases(string $projectId, string $personId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsListPurchases($projectId, $personId, $queryParameters), $fetch);
    }
    /**
     * Lists the person's subscriptions, most recently started first, including those of persons merged into them. A secret key includes its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsListSubscriptionsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListSubscriptionsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListSubscriptionsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListSubscriptionsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListSubscriptionsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonsPersonIdSubscriptionsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personsListSubscriptions(string $projectId, string $personId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsListSubscriptions($projectId, $personId, $queryParameters), $fetch);
    }
    /**
     * Lists the perks your team granted the person by hand, newest first, active, expired and revoked, including those granted to persons merged into them. A secret key lists its own environment's grants; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsListGrantsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListGrantsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListGrantsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListGrantsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListGrantsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonsPersonIdGrantsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personsListGrants(string $projectId, string $personId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsListGrants($projectId, $personId, $queryParameters), $fetch);
    }
    /**
     * Grants the person a perk without a purchase, for support cases, testers or compensation, until `expiresAt` or for life. The person can use the perk while the grant or any purchase of it is active; the SDKs report it with the source `manual`. It carries no revenue. A secret key grants in its own environment; a person's own credentials grant in `production`, or in `test` with `x-environment: test`. Repeating the request with the same `Idempotency-Key` header answers the first grant. Fails with `not_found` (`person_not_found`) for an unknown or erased person and `not_found` (`perk_not_found`) for a perk the project does not have. Fails with `conflict` (`grant_already_active`) while the person has an active grant of the perk in the environment; revoke it first to change it. Fails with `conflict` (`idempotency_key_reused`) for a key already used for another person or perk, `invalid_request` (`grant_expiry_past`) for an `expiresAt` that has passed, and `invalid_request` (`grant_environment_required`) with `x-environment: all`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param \Voidhash\Generated\Core\Model\CreatePersonGrantBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string, //Names this grant, so sending the request again answers the grant it made instead of granting again. Keys are kept per project.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateGrantBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateGrantUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateGrantForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateGrantNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateGrantConflictException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateGrantInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonGrantJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsCreateGrant(string $projectId, string $personId, \Voidhash\Generated\Core\Model\CreatePersonGrantBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsCreateGrant($projectId, $personId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Revokes a grant, so the access it gave ends now. Purchases and subscriptions of the same perk keep giving it. Revoking a revoked grant answers it unchanged. A secret key revokes only its own environment's grants. Fails with `not_found` (`grant_not_found`) when the person has no such grant, and `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param string $grantId The grant's id, `grant_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsRevokeGrantBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsRevokeGrantUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsRevokeGrantForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsRevokeGrantNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsRevokeGrantInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonGrantJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsRevokeGrant(string $projectId, string $personId, string $grantId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsRevokeGrant($projectId, $personId, $grantId), $fetch);
    }
    /**
     * Lists the project's push topics that aren't archived, with whether the person gets each and where and when they chose. Fails with `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPushTopicsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPushTopicsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPushTopicsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPushTopicsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsListPushTopicsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonsPersonIdPushTopicsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personsListPushTopics(string $projectId, string $personId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsListPushTopics($projectId, $personId, $queryParameters), $fetch);
    }
    /**
     * Subscribes the person to a push topic or unsubscribes them, as when they ask your support to. It replaces the choice they made in your app. Fails with `not_found` (`person_not_found`) for an unknown or erased person, and `not_found` (`push_topic_not_found`) when the project has no such topic or it is archived.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param \Voidhash\Generated\Core\Model\SetPersonPushTopicBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonPushTopicJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsSetPushTopic(string $projectId, string $personId, string $topicId, \Voidhash\Generated\Core\Model\SetPersonPushTopicBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsSetPushTopic($projectId, $personId, $topicId, $requestBody), $fetch);
    }
    /**
     * Permanently erases a person's personal data, and that of every person merged into them, in the background. This cannot be undone. Name the person by exactly one of `personId` or `distinctId`. Fails with `invalid_request` (`erasure_target_required`) with neither, and `invalid_request` (`erasure_target_ambiguous`) with both. Purchases and revenue stay recorded against the anonymized person. Always answers 202 with the erasure: a request naming nobody records an erasure that is `completed` at once with a null `personId`, and repeating a request returns the existing erasure, starting it again when it `failed`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePersonErasureBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateErasureBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateErasureUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateErasureForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateErasureNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsCreateErasureInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonErasureJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsCreateErasure(string $projectId, \Voidhash\Generated\Core\Model\CreatePersonErasureBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsCreateErasure($projectId, $requestBody), $fetch);
    }
    /**
     * Reads an erasure and its progress. Fails with `not_found` (`erasure_not_found`) when the project has no such erasure.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $erasureId The erasure's id, `person_erasure_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetErasureBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetErasureUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetErasureForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetErasureNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsGetErasureInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonErasureJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function personsGetErasure(string $projectId, string $erasureId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonsGetErasure($projectId, $erasureId), $fetch);
    }
    /**
     * Lists the project's imports, the latest first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonImportsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Starts an import, `uploading` until you conclude it; add its rows with `PUT .../person-imports/{importId}/rows`. A project has one import uploading or running at a time. Fails with `conflict` (`person_import_in_progress`) while it has one, naming it: continue it, or cancel it first. Give `mappingFingerprint` to recognize the column mapping when an upload continues; it is returned with the import.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePersonImportBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonImport : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreatePersonImportBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Reads an import, to follow its progress or to continue its upload from `uploadedThroughRow`. Fails with `not_found` (`person_import_not_found`) when the project has no such import.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $importId The import's id, `person_import_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonImport : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsGet(string $projectId, string $importId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsGet($projectId, $importId), $fetch);
    }
    /**
     * The import's report: each row in file order and what became of it, of one `outcome` or with or without a warning if asked. Kept for 30 days after the import ends; the import's counts stay.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $importId The import's id, `person_import_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "outcome"?: string, //Only the rows with this outcome; all of them when left out.
     *    "hasWarning"?: string, //`true` for only the rows that applied with a warning, `false` for only those without one.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListRowsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListRowsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListRowsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListRowsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsListRowsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPersonImportsImportIdRowsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsListRows(string $projectId, string $importId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsListRows($projectId, $importId, $queryParameters), $fetch);
    }
    /**
     * Adds up to 1,000 rows of the file to an import still `uploading`, each for the line it came from, and records that every line through `throughRow` was sent. A row for a line the import holds already is kept as it was, so a request that may not have arrived can be sent again. Rows are checked when they are applied, so a row that breaks the rules fails alone and the import's report says why. Fails with `invalid_request` for a row over 16 KiB or past `throughRow`, with `conflict` (`person_import_closed`) once the import was concluded or ended, and with `conflict` (`person_import_row_limit`) past 1,000,000 rows.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $importId The import's id, `person_import_...`.
     * @param \Voidhash\Generated\Core\Model\AddPersonImportRowsBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsConflictException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonImport : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsAddRows(string $projectId, string $importId, \Voidhash\Generated\Core\Model\AddPersonImportRowsBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsAddRows($projectId, $importId, $requestBody), $fetch);
    }
    /**
     * Says you sent every row: the import runs, applying them in the background, and answers 202. Concluding an import that no longer uploads returns it unchanged. Fails with `conflict` (`person_import_incomplete`) when the import holds another number of rows than `rowCount`; send the missing ones and conclude again.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $importId The import's id, `person_import_...`.
     * @param \Voidhash\Generated\Core\Model\ConcludePersonImportBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsConcludeBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsConcludeUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsConcludeForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsConcludeNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsConcludeConflictException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsConcludeInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonImport : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsConclude(string $projectId, string $importId, \Voidhash\Generated\Core\Model\ConcludePersonImportBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsConclude($projectId, $importId, $requestBody), $fetch);
    }
    /**
     * Cancels an import uploading or running, at once: a row being applied rolls back, no other row is applied, and the data of rows not applied is deleted, for a large import within a few minutes. Canceling an import that already ended returns it unchanged.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $importId The import's id, `person_import_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCancelBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCancelUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCancelForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCancelNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsCancelInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonImport : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsCancel(string $projectId, string $importId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsCancel($projectId, $importId), $fetch);
    }
    /**
     * Runs a `failed` import again and answers 202: it applies the rows not applied yet and those Voidhash could not write. Fails with `conflict` (`person_import_not_failed`) for an import that has not failed, with `conflict` (`person_import_in_progress`) while the project has another import open, and with `conflict` (`person_import_expired`) once the import ended more than 30 days ago and its rows were removed: import the file again.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $importId The import's id, `person_import_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsRetryBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsRetryUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsRetryForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsRetryNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsRetryConflictException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsRetryInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonImport : \Psr\Http\Message\ResponseInterface)
     */
    public function personImportsRetry(string $projectId, string $importId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PersonImportsRetry($projectId, $importId), $fetch);
    }
    /**
     * Lists the project's products, optionally only one `type` or the one with a `slug`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "type"?: string, //Only products of this type: `subscription`, `one_time` or `one_time_consumable`.
     *    "slug"?: string, //Only the product with this slug; the page then holds at most one.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdProductsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function productsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a product. A subscription needs a `billingPeriod`; a one-time product has none. Fails with `conflict` (`product_slug_taken`) when the slug is in use.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateProductBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\ProductsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProductJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function productsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateProductBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a product. Fails with `conflict` (`product_in_use`) while store products are mapped to it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\ProductsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function productsDelete(string $projectId, string $productId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsDelete($projectId, $productId), $fetch);
    }
    /**
     * Reads one product.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProductJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function productsGet(string $projectId, string $productId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsGet($projectId, $productId), $fetch);
    }
    /**
     * Renames a product or changes its slug. Its type and billing period cannot change. Fails with `conflict` (`product_slug_taken`) when another product in the project uses the slug.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateProductBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProductJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function productsUpdate(string $projectId, string $productId, \Voidhash\Generated\Core\Model\UpdateProductBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsUpdate($projectId, $productId, $requestBody), $fetch);
    }
    /**
     * Lists the perks a purchase of the product gives access to.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsListPerksBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListPerksUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListPerksForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListPerksNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListPerksInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdProductsProductIdPerksGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function productsListPerks(string $projectId, string $productId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsListPerks($projectId, $productId, $queryParameters), $fetch);
    }
    /**
     * Stops the product giving access to the perk. Fails with `not_found` (`perk_not_granted`) when it does not grant it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param string $perkId The id of the perk, `perk_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemovePerkBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemovePerkUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemovePerkForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemovePerkNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemovePerkInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function productsRemovePerk(string $projectId, string $productId, string $perkId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsRemovePerk($projectId, $productId, $perkId), $fetch);
    }
    /**
     * Makes a purchase of the product give access to the perk. Adding a perk the product already gives changes nothing.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param string $perkId The id of the perk, `perk_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsAddPerkBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsAddPerkUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsAddPerkForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsAddPerkNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsAddPerkInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PerkJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function productsAddPerk(string $projectId, string $productId, string $perkId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsAddPerk($projectId, $productId, $perkId), $fetch);
    }
    /**
     * Lists the credits the product adds when it is bought and each time it renews, one entry per currency.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsListCreditsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListCreditsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListCreditsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListCreditsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsListCreditsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdProductsProductIdCreditsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function productsListCredits(string $projectId, string $productId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsListCredits($projectId, $productId, $queryParameters), $fetch);
    }
    /**
     * Stops the product adding credits of the currency. Credits already added stay. Fails with `not_found` (`product_credit_not_found`) when it does not add them.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param string $creditCurrencyId The id of the credit currency, `cred_cur_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemoveCreditBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemoveCreditUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemoveCreditForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemoveCreditNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsRemoveCreditInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function productsRemoveCredit(string $projectId, string $productId, string $creditCurrencyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsRemoveCredit($projectId, $productId, $creditCurrencyId), $fetch);
    }
    /**
     * Makes purchases and renewals of the product add credits of the currency, or changes how many. It counts for charges made from now on; subscribers get their first credits at their next renewal. Fails with `invalid_request` (`credit_amount_invalid`) for an amount out of range, `invalid_request` (`credit_subscription_only`) for a trial amount or `period_end` on a one-time product, and `conflict` (`credit_currency_archived`) when adding an archived currency. Fails with `not_found` (`product_not_found`, `credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param string $creditCurrencyId The id of the credit currency, `cred_cur_...`.
     * @param \Voidhash\Generated\Core\Model\UpsertProductCreditBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditConflictException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProductCreditJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function productsUpsertCredit(string $projectId, string $productId, string $creditCurrencyId, \Voidhash\Generated\Core\Model\UpsertProductCreditBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProductsUpsertCredit($projectId, $productId, $creditCurrencyId, $requestBody), $fetch);
    }
    /**
     * Lists the organization's projects. Fails with `not_found` (`organization_not_found`) for an organization the credential cannot use.
     * @param string $organizationId The organization's id, `org_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1OrganizationsOrganizationIdProjectsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsList(string $organizationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsList($organizationId, $queryParameters), $fetch);
    }
    /**
     * Creates a project with a publishable key. Its slug is derived from the name and made unique within the organization, so it may differ from the name. Only a person can create a project. Fails with `not_found` (`organization_not_found`) for an organization the credential cannot use.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\CreateProjectBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsCreate(string $organizationId, \Voidhash\Generated\Core\Model\CreateProjectBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsCreate($organizationId, $requestBody), $fetch);
    }
    /**
     * Permanently deletes a project and everything in it: its catalog, keys, people, purchases and analytics. Only a person can delete a project.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsDelete(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsDelete($projectId), $fetch);
    }
    /**
     * Reads one project.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsGet(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsGet($projectId), $fetch);
    }
    /**
     * Renames a project. Its slug never changes. Only a person can rename a project.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\UpdateProjectBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsUpdate(string $projectId, \Voidhash\Generated\Core\Model\UpdateProjectBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsUpdate($projectId, $requestBody), $fetch);
    }
    /**
     * Removes the project's logo. Only a person can change the logo. Fails with `unavailable` (`file_storage_unavailable`) when file storage cannot be reached.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsRemoveAvatarBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsRemoveAvatarUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsRemoveAvatarForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsRemoveAvatarNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsRemoveAvatarInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsRemoveAvatarServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsRemoveAvatar(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsRemoveAvatar($projectId), $fetch);
    }
    /**
     * Replaces the project's logo with the PNG, JPEG or WebP image in the body, up to 2 MB, and returns the project with its new `logoUrl`. Only a person can change the logo. Fails with `invalid_request` (`invalid_image`) for an image it refuses, `conflict` (`avatar_busy`) when the image is still being checked or changed at the same time, and `unavailable` (`file_storage_unavailable`) when file storage cannot be reached.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AvatarImageBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsSetAvatarBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsSetAvatarUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsSetAvatarForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsSetAvatarNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsSetAvatarConflictException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsSetAvatarInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsSetAvatarServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsSetAvatar(string $projectId, \Voidhash\Generated\Core\Model\AvatarImageBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsSetAvatar($projectId, $requestBody), $fetch);
    }
    /**
     * Reads the project's settings: how purchases reported by another account are shared, whether store sandbox purchases unlock production apps, and the conversion ad spend is measured against.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsGetSettings(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsGetSettings($projectId), $fetch);
    }
    /**
     * Changes the settings in the body; settings left out keep their values. Returns every setting. Store sandbox changes apply to requests from then on, and paid access sharing changes to purchases from then on; turning sharing off in an environment also ends the access other users have through shares there. The ads key conversion applies to past report ranges too.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\UpdateProjectSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsUpdateSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsUpdateSettings(string $projectId, \Voidhash\Generated\Core\Model\UpdateProjectSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsUpdateSettings($projectId, $requestBody), $fetch);
    }
    /**
     * Checks each setup result for this app against its current records. Restricted results disclose no evidence.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSetupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSetupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSetupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSetupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsGetSetupInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectSetup : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsGetSetup(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsGetSetup($projectId), $fetch);
    }
    /**
     * Asks one team administrator for help with a current setup step. Only a person can request help.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\SetupRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ProjectsStartSetupRequestBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsStartSetupRequestUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsStartSetupRequestForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsStartSetupRequestNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProjectsStartSetupRequestInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectSetup : \Psr\Http\Message\ResponseInterface)
     */
    public function projectsStartSetupRequest(string $projectId, \Voidhash\Generated\Core\Model\SetupRequest $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ProjectsStartSetupRequest($projectId, $requestBody), $fetch);
    }
    /**
     * Lists the project's push notification configurations, optionally only one `type`, without their credentials.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "type"?: string, //Only configurations for this push service: `fcm`, `apns` or `expo`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPushNotificationConfigurationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationConfigurationsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationConfigurationsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Adds a push service to the project. It starts disabled; save its settings and credentials with an update that enables it. A project has one configuration per push service. Fails with `conflict` (`push_notification_configuration_exists`) for another.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePushNotificationConfigurationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationConfigurationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationConfigurationsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreatePushNotificationConfigurationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationConfigurationsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a push notification configuration; push notifications already sent keep their history. Fails with `not_found` (`push_notification_configuration_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $configurationId The configuration's id, `push_conf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationConfigurationsDelete(string $projectId, string $configurationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationConfigurationsDelete($projectId, $configurationId), $fetch);
    }
    /**
     * Reads one push notification configuration without its credentials. Fails with `not_found` (`push_notification_configuration_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $configurationId The configuration's id, `push_conf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationConfigurationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationConfigurationsGet(string $projectId, string $configurationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationConfigurationsGet($projectId, $configurationId), $fetch);
    }
    /**
     * Renames, enables or disables a push notification configuration, or changes its settings. Fields left out of `configuration`, credentials included, keep their stored values, so a provider can be enabled without sending its credential again. Enabling validates the settings, while a disabled configuration saves incomplete settings. Fails with `invalid_request` (`invalid_push_notification_configuration`) when enabling with incomplete settings. Fails with `conflict` (`push_notification_configuration_key_taken`) when another configuration of the project uses the same credentials. The last update wins.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $configurationId The configuration's id, `push_conf_...`.
     * @param \Voidhash\Generated\Core\Model\UpdatePushNotificationConfigurationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationConfigurationsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationConfigurationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationConfigurationsUpdate(string $projectId, string $configurationId, \Voidhash\Generated\Core\Model\UpdatePushNotificationConfigurationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationConfigurationsUpdate($projectId, $configurationId, $requestBody), $fetch);
    }
    /**
     * Reads the project's limits on push notifications and its quiet hours. A project that never set them has none.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationSettingsGet(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationSettingsGet($projectId), $fetch);
    }
    /**
     * Changes the project's limits on push notifications or its quiet hours. They apply to every push sent from now on, by the API and by automations, except transactional ones; limits also count the pushes people got before. Pushes already held keep the time they were given, and are checked against the new settings when it comes. Fails with `invalid_request` (`invalid_push_notification_settings`) for quiet hours that are not two different 24-hour times at most 20 hours apart, an unknown time zone, or a limit on a topic the project does not have.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\UpdatePushNotificationSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationSettingsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationSettingsUpdate(string $projectId, \Voidhash\Generated\Core\Model\UpdatePushNotificationSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationSettingsUpdate($projectId, $requestBody), $fetch);
    }
    /**
     * Lists the project's push topics, archived ones included, in the order they were created. A project has at most 100 topics that aren't archived. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPushNotificationTopicsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationTopicsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationTopicsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a push topic. Apps offer it at once, and a push names it in `topicId`. Fails with `invalid_request` (`invalid_push_topic`) for a blank name, and `conflict` (`too_many_push_topics`) when the project has 100 topics that aren't archived.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePushNotificationTopicBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationTopicJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationTopicsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreatePushNotificationTopicBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationTopicsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one push topic. Fails with `not_found` (`push_topic_not_found`) when the project has no such topic.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationTopicJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationTopicsGet(string $projectId, string $topicId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationTopicsGet($projectId, $topicId), $fetch);
    }
    /**
     * Changes a push topic's name, description or default. Fails with `not_found` (`push_topic_not_found`) when the project has no such topic, and `invalid_request` (`invalid_push_topic`) for a blank name.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param \Voidhash\Generated\Core\Model\UpdatePushNotificationTopicBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationTopicJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationTopicsUpdate(string $projectId, string $topicId, \Voidhash\Generated\Core\Model\UpdatePushNotificationTopicBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationTopicsUpdate($projectId, $topicId, $requestBody), $fetch);
    }
    /**
     * Archives a push topic: apps no longer offer it, and nothing can be sent about it. People's choices are kept. Archiving an archived topic answers it unchanged. Fails with `not_found` (`push_topic_not_found`) when the project has no such topic.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationTopicJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationTopicsArchive(string $projectId, string $topicId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationTopicsArchive($projectId, $topicId), $fetch);
    }
    /**
     * Brings an archived push topic back, with the choices people had made. Fails with `not_found` (`push_topic_not_found`) when the project has no such topic, and `conflict` (`too_many_push_topics`) when the project has 100 topics that aren't archived.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUnarchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationTopicsUnarchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PushNotificationTopicJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function pushNotificationTopicsUnarchive(string $projectId, string $topicId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PushNotificationTopicsUnarchive($projectId, $topicId), $fetch);
    }
    /**
     * Lists the project's referral programs, oldest first, ones that are off included. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListProgramsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListProgramsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListProgramsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListProgramsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListProgramsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdReferralProgramsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function referralsListPrograms(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReferralsListPrograms($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a referral program, off unless `isEnabled` is true. Its key is permanent. Fails with `invalid_request` (`referral_key_invalid`) for a key that is not lowercase letters, digits, dashes and underscores, with `conflict` (`referral_key_taken`) when another program uses the key, and with `conflict` (`referral_program_limit_reached`) when the project has 20. Fails with `invalid_request` (`referral_reward_invalid`) for a reward that is neither a perk of the project for 1 to 3650 days nor credits of its active currencies, `invalid_request` (`referral_reward_required`) when neither person gets anything, `invalid_request` (`referral_waiting_days_invalid`) for a waiting period outside 0 to 365 days, `invalid_request` (`referral_monthly_limit_invalid`) for a limit outside 1 to 10000, `invalid_request` (`referral_link_path_invalid`) for a path that does not begin with a single slash or has a query, and `invalid_request` (`referral_name_invalid`) for a name that is empty or over 255 characters.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramConflictException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function referralsCreateProgram(string $projectId, \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReferralsCreateProgram($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one referral program. Fails with `not_found` (`referral_program_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $referralProgramId The program's id, `ref_prog_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function referralsGetProgram(string $projectId, string $referralProgramId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReferralsGetProgram($projectId, $referralProgramId), $fetch);
    }
    /**
     * Changes a referral program for friends who join from now on: one who already joined keeps the trigger, rewards and waiting period they joined with. Turning it off stops new friends and new rewards, and gives the rewards already waiting. The monthly limit applies to every reward from now on. A reward you send replaces the old one whole. Fails with `not_found` (`referral_program_not_found`). Fails with `invalid_request` (`referral_reward_invalid`) for a reward that is neither a perk of the project for 1 to 3650 days nor credits of its active currencies, `invalid_request` (`referral_reward_required`) when neither person gets anything, `invalid_request` (`referral_waiting_days_invalid`) for a waiting period outside 0 to 365 days, `invalid_request` (`referral_monthly_limit_invalid`) for a limit outside 1 to 10000, `invalid_request` (`referral_link_path_invalid`) for a path that does not begin with a single slash or has a query, and `invalid_request` (`referral_name_invalid`) for a name that is empty or over 255 characters.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $referralProgramId The program's id, `ref_prog_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateReferralProgramBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function referralsUpdateProgram(string $projectId, string $referralProgramId, \Voidhash\Generated\Core\Model\UpdateReferralProgramBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReferralsUpdateProgram($projectId, $referralProgramId, $requestBody), $fetch);
    }
    /**
     * Counts what came of a referral program since it was created. A secret key reads its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `not_found` (`referral_program_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $referralProgramId The program's id, `ref_prog_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramResultsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramResultsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramResultsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramResultsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsGetProgramResultsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReferralProgramResultsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function referralsGetProgramResults(string $projectId, string $referralProgramId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReferralsGetProgramResults($projectId, $referralProgramId), $fetch);
    }
    /**
     * Lists friends who joined with an invitation, newest first, with both people's rewards: all of them, a program's, or those one person takes part in. A secret key lists its own environment; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`referral_person_ambiguous`) with both `personId` and `distinctId`, `invalid_request` (`invalid_cursor`) for a cursor this list did not return, `not_found` (`referral_program_not_found`) for an unknown program, and `not_found` (`person_not_found`) for an unknown or erased person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "referralProgramId"?: string, //Only referrals of this program, `ref_prog_...`.
     *    "personId"?: string, //Only referrals this person takes part in, as inviter or friend. Send this or `distinctId`.
     *    "distinctId"?: string, //Only referrals of the person with this distinct id, such as your own user id. Send this or `personId`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdReferralsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function referralsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReferralsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Cancels a reward that is still waiting, for good, and answers its referral. The other person's reward is not touched. Cancelling it again changes nothing. A secret key cancels rewards of its own environment. Fails with `not_found` (`referral_reward_not_found`), and with `conflict` (`referral_reward_not_waiting`) for a reward that was given or cancelled already.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $referralRewardId The reward's id, `ref_reward_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCancelRewardBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCancelRewardUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCancelRewardForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCancelRewardNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCancelRewardConflictException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCancelRewardInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReferralJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function referralsCancelReward(string $projectId, string $referralRewardId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReferralsCancelReward($projectId, $referralRewardId), $fetch);
    }
    /**
     * Lists web purchases that got a redemption link, newest first, with who redeemed them and when. Name a person with `personId` or `distinctId` to list only what they bought or redeemed, persons merged into them included; one who doesn't exist has none. Purchases nobody redeemed are forgotten 30 days after they were made. A secret key lists its own environment's; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`person_ambiguous`) with both, and `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "personId"?: string, //Only what this person bought or redeemed, by their id.
     *    "distinctId"?: string, //Only what this person bought or redeemed, by a distinct id.
     *    "stripeCheckoutSessionId"?: string, //Only those of this Stripe Checkout Session.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdRedemptionsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function redemptionsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RedemptionsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Makes a one-time link for a paid Checkout Session of your own Stripe account. The person who opens it in the app gets what the session sold; they need no account. Links work for an hour, and every call makes another one: the first redeemed spends the rest. A secret key takes only sessions of its own environment. Voidhash records the payment first if Stripe's webhook hasn't arrived yet. Fails with `not_found` (`checkout_session_not_found`) for a session your Stripe account doesn't have; `conflict` (`checkout_session_not_paid`) until it is paid, `conflict` (`checkout_product_not_mapped`) when its price is mapped to no product, `conflict` (`purchase_not_recorded`) while the payment can't be read yet, `conflict` (`purchase_ended`) once it was refunded or expired, `conflict` (`checkout_session_redeemed`) when it was redeemed and `isReissue` isn't set, and `conflict` (`stripe_not_connected`); `invalid_request` (`invalid_checkout_session`, `checkout_session_environment`, `invalid_email`, `invalid_answers`); and `unavailable` (`stripe_unavailable`) when Stripe can't be asked.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\RedemptionLink : \Psr\Http\Message\ResponseInterface)
     */
    public function redemptionsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RedemptionsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Retrieves one redemption: whether it was redeemed, when and by whom. Its link isn't part of it, as Voidhash keeps only a hash. Fails with `not_found` (`redemption_not_found`) for one of another environment too.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $redemptionId The redemption's id, `redemption_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\Redemption : \Psr\Http\Message\ResponseInterface)
     */
    public function redemptionsGet(string $projectId, string $redemptionId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RedemptionsGet($projectId, $redemptionId), $fetch);
    }
    /**
     * Lists the refunds people asked the App Store for, newest first, with what the store was told and what it decided. Name a person with `personId` or `distinctId` to list only theirs, those of persons merged into them included; one who doesn't exist has none. A secret key lists its own environment's; a person's own credentials choose with `x-environment`: `production` (the default), `test` or `all`. Fails with `invalid_request` (`person_ambiguous`) with both, and `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "personId"?: string, //Only this person's requests, by their id.
     *    "distinctId"?: string, //Only this person's requests, by a distinct id.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdRefundRequestsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function refundRequestsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RefundRequestsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads how the project answers the App Store when a person asks it for a refund. A new project answers nothing.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\RefundSettings : \Psr\Http\Message\ResponseInterface)
     */
    public function refundRequestsGetSettings(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RefundRequestsGetSettings($projectId), $fetch);
    }
    /**
     * Changes how the project answers refund requests; what is left out keeps its value, and `policies` replaces the whole list. The first policy that matches a request decides, and a request that none matches is not answered. Nothing is sent about a person without their consent, or your terms covering it. Requests already decided keep their answer. Fails with `invalid_request` (`invalid_refund_settings`) for two policies with one id, a range whose least is more than its most, or a product the project doesn't have.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\UpdateRefundSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsUpdateSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsUpdateSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsUpdateSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsUpdateSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsUpdateSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\RefundSettings : \Psr\Http\Message\ResponseInterface)
     */
    public function refundRequestsUpdateSettings(string $projectId, \Voidhash\Generated\Core\Model\UpdateRefundSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RefundRequestsUpdateSettings($projectId, $requestBody), $fetch);
    }
    /**
     * Removes what was set for one person's refund requests, so the policies decide about those not decided yet. Clearing what isn't set changes nothing. The person is named, and the environment chosen, as when setting it, and it fails the same way.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "personId"?: string, //The person's id, `person_...`.
     *    "distinctId"?: string, //A distinct id of the person, such as your own user id.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsClearPreferenceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsClearPreferenceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsClearPreferenceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsClearPreferenceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsClearPreferenceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function refundRequestsClearPreference(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RefundRequestsClearPreference($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads what the App Store is told about one person's refund requests whatever the policies say, or null when the policies decide. Name the person with exactly one of `personId` or `distinctId`. A secret key reads its own environment's preference; a person's own credentials choose with `x-environment`: `production` (the default) or `test`. Fails with `invalid_request` (`person_required`, `person_ambiguous`) with neither or both, `not_found` (`person_not_found`) for an unknown or erased person, and `invalid_request` (`refund_environment_required`) with `x-environment: all`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "personId"?: string, //The person's id, `person_...`.
     *    "distinctId"?: string, //A distinct id of the person, such as your own user id.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetPreferenceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetPreferenceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetPreferenceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetPreferenceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsGetPreferenceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonRefundPreference : \Psr\Http\Message\ResponseInterface)
     */
    public function refundRequestsGetPreference(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RefundRequestsGetPreference($projectId, $queryParameters), $fetch);
    }
    /**
     * Sets what the App Store is told about one person's refund requests, over the policies. It never replaces consent, and nothing is sent while answering is off. The store takes it into account but decides itself. Name the person with exactly one of `personId` or `distinctId`. It applies to requests not decided yet, in one environment: a secret key's own, or with a person's own credentials `production`, or `test` with `x-environment: test`, which covers sandbox purchases. Fails with `invalid_request` (`person_required`, `person_ambiguous`) with neither or both, `not_found` (`person_not_found`) for an unknown or erased person, and `invalid_request` (`refund_environment_required`) with `x-environment: all`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\SetRefundPreferenceBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsSetPreferenceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsSetPreferenceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsSetPreferenceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsSetPreferenceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RefundRequestsSetPreferenceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PersonRefundPreference : \Psr\Http\Message\ResponseInterface)
     */
    public function refundRequestsSetPreference(string $projectId, \Voidhash\Generated\Core\Model\SetRefundPreferenceBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\RefundRequestsSetPreference($projectId, $requestBody), $fetch);
    }
    /**
     * Reads the project's products, perks, locations, enabled providers and the natively rendered components of its deployed flows. The `ETag` is a `sha256:<hex>` hash of the response, which changes with anything in it, including what the version leaves out. Answers `304` without a body when `If-None-Match` names the current `ETag`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "if-none-match"?: string, //The `ETag` of a previous response, or several separated by commas; when the response would be the same, the answer is `304` without a body.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ProjectSchemaResponseJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function schemaGet(string $projectId, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SchemaGet($projectId, $headerParameters), $fetch);
    }
    /**
     * Reads only the schema's version, to check whether generated code is out of date without the body. The `ETag` is the version. Answers `304` without a body when `If-None-Match` names it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "if-none-match"?: string, //The `ETag` of a previous response, or several separated by commas; when the response would be the same, the answer is `304` without a body.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetVersionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetVersionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetVersionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetVersionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetVersionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SchemaVersionJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function schemaGetVersion(string $projectId, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SchemaGetVersion($projectId, $headerParameters), $fetch);
    }
    /**
     * Reads the names of the events the project's apps sent in the last 90 days, in production or the test environment, with their properties and the types of their values, never the values. Read from the events received, at most a minute old, and not part of the schema's version. Needs permission to read analytics.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetEventsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetEventsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetEventsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetEventsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SchemaGetEventsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SchemaEventsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function schemaGetEvents(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SchemaGetEvents($projectId), $fetch);
    }
    /**
     * Reads the SDK's measurement configuration before asking install sources.
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkGetMeasurementConfigBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetMeasurementConfigUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetMeasurementConfigTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetMeasurementConfigInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkMeasurementConfig : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkGetMeasurementConfig(array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkGetMeasurementConfig($headerParameters), $fetch);
    }
    /**
     * Reads the caller's installation. An unknown install or one belonging to anyone else is pending.
     * @param array{
     *    "installId": string, //The UUID of this installation.
     * } $queryParameters
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkGetAttributionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetAttributionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetAttributionTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetAttributionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkInstallAttribution : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkGetAttribution(array $queryParameters = [], array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkGetAttribution($queryParameters, $headerParameters), $fetch);
    }
    /**
     * Reads the person `x-distinct-id` names, with the perks they can use and their subscriptions and purchases. Fails with `Api/SdkPersonNotFoundError` when no person has the distinct id. The SDKs call the client API for you; prefer them.
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkGetPersonBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetPersonUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetPersonNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetPersonTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetPersonInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkPersonJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkGetPerson(array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkGetPerson($headerParameters), $fetch);
    }
    /**
     * Identifies the anonymous person `x-distinct-id` names as `distinctId`, your id for the user, merging the two, and returns the identified person. From an identified distinct id it merges nothing and returns the person `distinctId` names, or fails with `Api/SdkPersonNotFoundError` when there is none. Fails with `Api/SdkPersonAlreadyIdentifiedError` when `distinctId` belongs to another identified person.
     * @param \Voidhash\Generated\Core\Model\SdkIdentifyBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkIdentifyPersonBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkIdentifyPersonUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkIdentifyPersonNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkIdentifyPersonConflictException
     * @throws \Voidhash\Generated\Core\Exception\SdkIdentifyPersonTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkIdentifyPersonInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkPersonJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkIdentifyPerson(\Voidhash\Generated\Core\Model\SdkIdentifyBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkIdentifyPerson($requestBody, $headerParameters), $fetch);
    }
    /**
     * Writes the email, name and traits of the person `x-distinct-id` names, or applies `operations` to them, and returns the person. A retried write with the same `clientEventId`, or `operations` with the same `operationId`, are applied once. Fails with `Api/SdkValidationError` for `operations` that break a limit or do not fit what the person holds, and changes nothing then.
     * @param \Voidhash\Generated\Core\Model\SdkSyncPersonAttributesBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncPersonAttributesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncPersonAttributesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncPersonAttributesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncPersonAttributesTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncPersonAttributesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkPersonJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkSyncPersonAttributes(\Voidhash\Generated\Core\Model\SdkSyncPersonAttributesBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkSyncPersonAttributes($requestBody, $headerParameters), $fetch);
    }
    /**
     * Reports a store transaction from the device. Voidhash verifies it with the store, records the purchase and grants its perks. One client address may send 300 a minute per project; past that the answer is 429 with a `Retry-After` header. Fails with `Api/SdkTransactionRejectedError` when the store can never accept the transaction as sent.
     * @param mixed $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers. At most 255 characters.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded"?: string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build"?: string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode"?: string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform"?: string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor"?: string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk"?: string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version"?: string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncTransactionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncTransactionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncTransactionUnprocessableEntityException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncTransactionTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkSyncTransactionInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkSyncTransactionResponseJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkSyncTransaction($requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkSyncTransaction($requestBody, $headerParameters), $fetch);
    }
    /**
     * Signs an App Store promotional offer for the person, so the app can buy the product at the offer's price. Fails with `Api/SdkPromotionalOfferUnavailableError` when the App Store is not set up for the app or the product's mapping lists no such offer; do not sell the product at its regular price instead.
     * @param \Voidhash\Generated\Core\Model\SdkPromotionalOfferSignatureBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkSignPromotionalOfferBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkSignPromotionalOfferUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkSignPromotionalOfferUnprocessableEntityException
     * @throws \Voidhash\Generated\Core\Exception\SdkSignPromotionalOfferTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkSignPromotionalOfferInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkPromotionalOfferSignatureJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkSignPromotionalOffer(\Voidhash\Generated\Core\Model\SdkPromotionalOfferSignatureBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkSignPromotionalOffer($requestBody, $headerParameters), $fetch);
    }
    /**
     * Records a simulated purchase from a debug build in development mode, at the product's development price, as a test purchase. Use the test publishable key.
     * @param \Voidhash\Generated\Core\Model\SdkDevelopmentPurchaseBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkDevelopmentPurchaseBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkDevelopmentPurchaseUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkDevelopmentPurchaseTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkDevelopmentPurchaseInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkDevelopmentPurchaseResponseJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkDevelopmentPurchase(\Voidhash\Generated\Core\Model\SdkDevelopmentPurchaseBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkDevelopmentPurchase($requestBody, $headerParameters), $fetch);
    }
    /**
     * Evaluates feature flags for the person `x-distinct-id` names: whether each flag is on, its variant and its value (`payload`).
     * @param \Voidhash\Generated\Core\Model\EvaluateFeatureFlagsBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkEvaluateFeatureFlagsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkEvaluateFeatureFlagsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkEvaluateFeatureFlagsTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkEvaluateFeatureFlagsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkFeatureFlagsResponseJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkEvaluateFeatureFlags(\Voidhash\Generated\Core\Model\EvaluateFeatureFlagsBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkEvaluateFeatureFlags($requestBody, $headerParameters), $fetch);
    }
    /**
     * Opens a temporary device preview. Enter the returned code in Studio to send a build of this project.
     * @param \Voidhash\Generated\Core\Model\SdkStartFlowPreviewBody $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkStartFlowPreviewBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkStartFlowPreviewUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkStartFlowPreviewForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SdkStartFlowPreviewTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkStartFlowPreviewInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkFlowPreviewSession : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkStartFlowPreview(\Voidhash\Generated\Core\Model\SdkStartFlowPreviewBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkStartFlowPreview($requestBody, $headerParameters), $fetch);
    }
    /**
     * Checks a device's private preview session for a new build, or ends the session. Poll only while the preview is open.
     * @param \Voidhash\Generated\Core\Model\SdkPollFlowPreviewBody $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkPollFlowPreviewBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkPollFlowPreviewUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkPollFlowPreviewForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SdkPollFlowPreviewTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkPollFlowPreviewInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkFlowPreviewUpdate : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkPollFlowPreview(\Voidhash\Generated\Core\Model\SdkPollFlowPreviewBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkPollFlowPreview($requestBody, $headerParameters), $fetch);
    }
    /**
     * Resolves what a paywall location shows the person: the paywall and its deployed build (`paywallRelease`), with where to download it. Requires a publishable key, a fresh x-nonce and a complete installation report. Answers null without a compatible, approved build and signed assignment for this app.
     * @param \Voidhash\Generated\Core\Model\SdkResolvePaywallBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     *    "x-ui-family"?: string, //The installed flow family, flow:1.
     *    "x-ui-features"?: string, //Comma-separated installed features. Include closed-logic and only supported extensions from as-ports-1, as-buffer-1, as-draw-1, as-draw-2, closed-accessibility-1, closed-accessibility-2, keyed-paging-1, feedback-1 and store-results.
     *    "x-ui-package-abi"?: string, //The exact installed flow package format, 19.
     *    "x-ui-package-flags"?: string, //The exact supported package flags, 1.
     *    "x-ui-guest-abi"?: string, //The installed guest ABI, 5 or 0 without a guest interpreter.
     *    "x-ui-draw-list"?: string, //Installed draw list version, 0, 2 or 3. Weighted text requires 3.
     *    "x-ui-subject-generation"?: string, //Opaque local identity generation. Rotate on sign-out or identity change and reject replies from previous generations.
     *    "x-ui-native-components"?: string, //The native components the SDK's paywall engine provides, as comma-separated `id@version` entries.
     *    "x-ui-runtime-bridge"?: string, //Omit for linked renderers. Module bridge 2 uses separate framing. Downloaded runtimes are disabled.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkResolvePaywallBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkResolvePaywallUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkResolvePaywallTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkResolvePaywallInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkResolvePaywall(\Voidhash\Generated\Core\Model\SdkResolvePaywallBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkResolvePaywall($requestBody, $headerParameters), $fetch);
    }
    /**
     * Reads the project's products, perks and locations, keyed by slug, in the shape the SDKs use, with the schema's version. The `ETag` is a `sha256:<hex>` hash of the response, which changes with anything in it, including the products' ids, which the version leaves out. Answers `304` without a body when `If-None-Match` names the current `ETag`. `schema.get` serves the same schema to the management API.
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkGetSdkSchemaBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetSdkSchemaUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetSdkSchemaTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetSdkSchemaInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkSchemaJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkGetSdkSchema(array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkGetSdkSchema($headerParameters), $fetch);
    }
    /**
     * Registers the device's push credential for the person `x-distinct-id` names, creating an anonymous person when there is none, and returns the device's id.
     * @param \Voidhash\Generated\Core\Model\RegisterDeviceBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkRegisterDeviceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkRegisterDeviceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkRegisterDeviceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SdkRegisterDeviceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkRegisterDeviceTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkRegisterDeviceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\RegisterDeviceResponseJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkRegisterDevice(\Voidhash\Generated\Core\Model\RegisterDeviceBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkRegisterDevice($requestBody, $headerParameters), $fetch);
    }
    /**
     * Replaces the push credential of a device the person registered, keeping its id. Fails with `Api/PushDeviceNotFoundError` when the id is unknown or another person's.
     * @param \Voidhash\Generated\Core\Model\RefreshDeviceBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkRefreshDeviceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkRefreshDeviceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkRefreshDeviceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SdkRefreshDeviceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkRefreshDeviceTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkRefreshDeviceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkRefreshDevice(\Voidhash\Generated\Core\Model\RefreshDeviceBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkRefreshDevice($requestBody, $headerParameters), $fetch);
    }
    /**
     * Stops push notifications to a device the person registered. Fails with `Api/PushDeviceNotFoundError` when the id is unknown or another person's.
     * @param \Voidhash\Generated\Core\Model\UnregisterDeviceBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkUnregisterDeviceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkUnregisterDeviceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkUnregisterDeviceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SdkUnregisterDeviceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkUnregisterDeviceTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkUnregisterDeviceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkUnregisterDevice(\Voidhash\Generated\Core\Model\UnregisterDeviceBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkUnregisterDevice($requestBody, $headerParameters), $fetch);
    }
    /**
     * Lists what the app's push notifications can be about, and which of it the person `x-distinct-id` names gets. Someone who never chose has each topic's default, and so has someone Voidhash doesn't know yet.
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkListPushTopicsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkListPushTopicsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkListPushTopicsTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkListPushTopicsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkPushTopicsResponseJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkListPushTopics(array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkListPushTopics($headerParameters), $fetch);
    }
    /**
     * Subscribes the person `x-distinct-id` names to a push topic or unsubscribes them, creating an anonymous person when there is none, and returns the topic as they have it now. Repeating a choice is safe. The latest choice counts, by `chosenAt`, so one a device reports late does not undo a newer one. Fails with `Api/PushTopicNotFoundError` when the app has no such topic or it is archived.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param \Voidhash\Generated\Core\Model\SdkSetPushTopicBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkPushTopicJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkSetPushTopic(string $topicId, \Voidhash\Generated\Core\Model\SdkSetPushTopicBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkSetPushTopic($topicId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Reports that the device got push notifications, by the delivery ids in their data. Repeating a report is safe, and it can come late and in any order: each delivery counts once. Ids the app has no such delivery for are ignored, and so is the whole report while the person has not agreed to analytics.
     * @param \Voidhash\Generated\Core\Model\SdkReportPushDeliveriesBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The end user's distinct id, or a delivery's id where the caller doesn't know it, as a notification extension doesn't. A report is about the device's deliveries, so nothing is looked up or stored for it.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id"?: string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded"?: string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build"?: string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode"?: string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform"?: string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor"?: string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk"?: string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version"?: string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkReportPushDeliveriesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkReportPushDeliveriesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkReportPushDeliveriesTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkReportPushDeliveriesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkReportPushDeliveries(\Voidhash\Generated\Core\Model\SdkReportPushDeliveriesBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkReportPushDeliveries($requestBody, $headerParameters), $fetch);
    }
    /**
     * Returns the invite link and code of the person `x-distinct-id` names in a referral program, made on the first request and the same ever after, with how many friends joined and the person's own rewards. Fails with `Api/SdkReferralProgramNotFoundError` when the app has no such program or it is off.
     * @param \Voidhash\Generated\Core\Model\SdkReferralBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkGetReferralBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetReferralUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetReferralNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetReferralUnprocessableEntityException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetReferralTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkGetReferralInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkReferralJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkGetReferral(\Voidhash\Generated\Core\Model\SdkReferralBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkGetReferral($requestBody, $headerParameters), $fetch);
    }
    /**
     * Has the person `x-distinct-id` names join with the referral code a friend gave them. A code that does not count is an answer, not an error. Sending it again answers the same. Attempts are limited by person, address and app, and refused with `Api/SdkRateLimitedError` and `Retry-After`.
     * @param \Voidhash\Generated\Core\Model\SdkApplyReferralCodeBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkApplyReferralCodeBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkApplyReferralCodeUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkApplyReferralCodeTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkApplyReferralCodeInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkReferralCodeResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkApplyReferralCode(\Voidhash\Generated\Core\Model\SdkApplyReferralCodeBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkApplyReferralCode($requestBody, $headerParameters), $fetch);
    }
    /**
     * Lists the messages in the inbox of the person `x-distinct-id` names, with what each says in their device's language. Someone Voidhash doesn't know yet has none. Messages sent with a key of the other environment are left out.
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkListInboxMessagesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkListInboxMessagesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkListInboxMessagesTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkListInboxMessagesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkInboxResponseJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkListInboxMessages(array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkListInboxMessages($headerParameters), $fetch);
    }
    /**
     * Marks messages of the person `x-distinct-id` names read and deletes others, on all their devices. Repeating a change is safe, and it can come late and in any order. Ids of messages that aren't in the person's inbox are ignored.
     * @param \Voidhash\Generated\Core\Model\SdkChangeInboxBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkChangeInboxBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkChangeInboxUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkChangeInboxTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkChangeInboxInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkChangeInbox(\Voidhash\Generated\Core\Model\SdkChangeInboxBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkChangeInbox($requestBody, $headerParameters), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\MeGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\MeGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\MeGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\MeGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\MeJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function meGet(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\MeGet(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\MeRemoveAvatarBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\MeRemoveAvatarUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\MeRemoveAvatarForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\MeRemoveAvatarInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\MeRemoveAvatarServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function meRemoveAvatar(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\MeRemoveAvatar(), $fetch);
    }
    /**
     * Replaces the person's picture with the image in the body and returns their profile. Only a person can change it, and not through an app limited to reading. Fails with `invalid_request` (`invalid_image`) for an image of the wrong type or size, `conflict` (`avatar_busy`) while an earlier upload is still being processed, and `unavailable` (`file_storage_unavailable`) when file storage cannot be reached.
     * @param \Voidhash\Generated\Core\Model\AvatarImageBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\MeSetAvatarBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\MeSetAvatarUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\MeSetAvatarForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\MeSetAvatarConflictException
     * @throws \Voidhash\Generated\Core\Exception\MeSetAvatarInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\MeSetAvatarServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\MeJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function meSetAvatar(\Voidhash\Generated\Core\Model\AvatarImageBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\MeSetAvatar($requestBody), $fetch);
    }
    /**
     * Lists the project's webhooks, without their secrets. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdWebhooksGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a webhook and returns it with its signing secret. This response is the only time the secret is shown; rotate it to get a new one. Fails with `invalid_request` (`invalid_webhook_url`) for a URL Voidhash cannot deliver to.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateWebhookBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebhookWithSecretJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateWebhookBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a webhook and its delivery history.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $webhookId The webhook's id, `wh_ep_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksDelete(string $projectId, string $webhookId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksDelete($projectId, $webhookId), $fetch);
    }
    /**
     * Reads one webhook, without its secret. Fails with `not_found` (`webhook_not_found`) when the project has no such webhook.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $webhookId The webhook's id, `wh_ep_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebhookJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksGet(string $projectId, string $webhookId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksGet($projectId, $webhookId), $fetch);
    }
    /**
     * Changes a webhook. Setting `status` to `active` resumes a `disabled` or `failed` webhook and clears its failure count. Fails with `invalid_request` (`invalid_webhook_url`) for a URL Voidhash cannot deliver to.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $webhookId The webhook's id, `wh_ep_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateWebhookBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebhookJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksUpdate(string $projectId, string $webhookId, \Voidhash\Generated\Core\Model\UpdateWebhookBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksUpdate($projectId, $webhookId, $requestBody), $fetch);
    }
    /**
     * Replaces the webhook's signing secret and returns the new one; this response is the only time it is shown. The previous secret stops working at once, so deploy the new one right after rotating.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $webhookId The webhook's id, `wh_ep_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRotateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRotateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRotateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRotateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRotateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebhookWithSecretJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksRotate(string $projectId, string $webhookId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksRotate($projectId, $webhookId), $fetch);
    }
    /**
     * Sends a `test.ping` event to the webhook in the background and answers 202 with its delivery, so you can check signing and connectivity. Read the delivery to see how the webhook answered.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $webhookId The webhook's id, `wh_ep_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksTestBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksTestUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksTestForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksTestNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksTestInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebhookDeliveryJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksTest(string $projectId, string $webhookId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksTest($projectId, $webhookId), $fetch);
    }
    /**
     * Lists the webhook's deliveries, newest first. Fails with `not_found` (`webhook_not_found`) when the project has no such webhook, and `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $webhookId The webhook's id, `wh_ep_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListDeliveriesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListDeliveriesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListDeliveriesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListDeliveriesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksListDeliveriesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdWebhooksWebhookIdDeliveriesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksListDeliveries(string $projectId, string $webhookId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksListDeliveries($projectId, $webhookId, $queryParameters), $fetch);
    }
    /**
     * Reads a delivery with every attempt made for it, including the webhook's status codes and response bodies. Fails with `not_found` (`webhook_delivery_not_found`) when the project has no such delivery.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $deliveryId The delivery's id, `wh_del_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetDeliveryBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetDeliveryUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetDeliveryForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetDeliveryNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksGetDeliveryInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebhookDeliveryWithAttemptsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksGetDelivery(string $projectId, string $deliveryId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksGetDelivery($projectId, $deliveryId), $fetch);
    }
    /**
     * Sends a `failed` or `exhausted` delivery again in the background and answers 202 with it. Fails with `conflict` (`webhook_delivery_not_retryable`) for a delivery that is pending, in progress or succeeded.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $deliveryId The delivery's id, `wh_del_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRetryDeliveryBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRetryDeliveryUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRetryDeliveryForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRetryDeliveryNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRetryDeliveryConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebhooksRetryDeliveryInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebhookDeliveryJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function webhooksRetryDelivery(string $projectId, string $deliveryId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebhooksRetryDelivery($projectId, $deliveryId), $fetch);
    }
    /**
     * Lists the project's automations, newest first; with `isArchived=true`, archived ones too. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "isArchived"?: string, //`true` lists archived automations too; they are left out by default.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAutomationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a draft automation. A draft can be saved with errors, which `issues` lists; nothing runs until it is activated.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAutomationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAutomationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Lists every trigger, step type and action with its fields, exits and results, the functions and condition operators, what a definition reads (the person, events and feature flags), the events Voidhash records and the limits: everything needed to write a definition.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetCatalogBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetCatalogUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetCatalogForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetCatalogNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetCatalogInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationCatalogJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsGetCatalog(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsGetCatalog($projectId), $fetch);
    }
    /**
     * Lists the cohorts a schedule's audience can name, by name. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListCohortsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListCohortsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListCohortsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListCohortsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListCohortsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAutomationsCohortsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsListCohorts(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsListCohorts($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads an automation with its draft definition and what is wrong with it. Fails with `not_found` (`automation_not_found`) when the project has no such automation.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsGet(string $projectId, string $automationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsGet($projectId, $automationId), $fetch);
    }
    /**
     * Changes an automation. A new `definition` replaces the draft; an active automation keeps running what it was activated with until it is activated again. Fails with `conflict` (`automation_revision_conflict`) when `expectedRevision` is out of date, and `conflict` (`automation_archived`) for an archived automation.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAutomationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsUpdate(string $projectId, string $automationId, \Voidhash\Generated\Core\Model\UpdateAutomationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsUpdate($projectId, $automationId, $requestBody), $fetch);
    }
    /**
     * Says whether the draft could be activated, listing everything that stops it, including what only this project's data can show, such as a missing push service. For a schedule it estimates the audience. Changes nothing, and is safe to repeat.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsExplainBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsExplainUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsExplainForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsExplainNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsExplainInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationReviewJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsExplain(string $projectId, string $automationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsExplain($projectId, $automationId), $fetch);
    }
    /**
     * Walks the draft for one person without sending or changing anything, and reports each visit of a step in order, a loop's rounds included, with the values it would read. Waits are skipped, and a wait for an event times out unless `receivedEvents` names it. Fails with `not_found` (`person_not_found`) for a person the project does not have.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param \Voidhash\Generated\Core\Model\TestAutomationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsTestBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsTestUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsTestForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsTestNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsTestConflictException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsTestInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationTestResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsTest(string $projectId, string $automationId, \Voidhash\Generated\Core\Model\TestAutomationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsTest($projectId, $automationId, $requestBody), $fetch);
    }
    /**
     * Publishes the draft as a new version and makes it live, or resumes a paused automation. People already in the flow stay on the version they started on. The caller needs the permissions of the flow's steps, such as sending notifications. Fails with `conflict` (`automation_invalid`) when the draft has errors, which `explain` lists, and `conflict` (`automation_archived`) for an archived automation.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsActivateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsActivateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsActivateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsActivateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsActivateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsActivateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsActivate(string $projectId, string $automationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsActivate($projectId, $automationId), $fetch);
    }
    /**
     * Stops an active automation at once: nobody enters, and people in the flow stay where they are until it is activated again. Fails with `conflict` (`automation_not_active`) for one that is not active.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsPauseBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsPauseUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsPauseForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsPauseNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsPauseConflictException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsPauseInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsPause(string $projectId, string $automationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsPause($projectId, $automationId), $fetch);
    }
    /**
     * Ends an automation and cancels every run still going. Its history stays readable.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsArchive(string $projectId, string $automationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsArchive($projectId, $automationId), $fetch);
    }
    /**
     * Brings an archived automation back as a draft.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsUnarchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsUnarchive(string $projectId, string $automationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsUnarchive($projectId, $automationId), $fetch);
    }
    /**
     * Lists what this automation has been activated with, latest first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListVersionsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListVersionsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListVersionsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListVersionsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListVersionsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAutomationsAutomationIdVersionsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsListVersions(string $projectId, string $automationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsListVersions($projectId, $automationId, $queryParameters), $fetch);
    }
    /**
     * Counts the automation's runs by outcome and, for each step, the runs that reached it and its visits, a loop's rounds each counted, across every version. Step counts cover the last 90 days.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetStatsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetStatsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetStatsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetStatsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetStatsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationStatsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsGetStats(string $projectId, string $automationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsGetStats($projectId, $automationId), $fetch);
    }
    /**
     * Lists the automation's runs, newest first, optionally only one person's or those in one `status`. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "personId"?: string, //Only the runs of the person with this id.
     *    "status"?: string, //Only runs in this state. `queued` and `waiting` both match every run that has not moved on yet.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListRunsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListRunsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListRunsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListRunsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsListRunsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAutomationsAutomationIdRunsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsListRuns(string $projectId, string $automationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsListRuns($projectId, $automationId, $queryParameters), $fetch);
    }
    /**
     * Takes one person through an active automation now, whatever its trigger and even if they went through it before. This does what the flow does: it sends real notifications. Fails with `conflict` (`automation_not_active`) for an automation that is not active, and `not_found` (`person_not_found`) for a person the project does not have.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $automationId The automation's id, `auto_...`.
     * @param \Voidhash\Generated\Core\Model\CreateAutomationRunBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateRunBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateRunUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateRunForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateRunNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateRunConflictException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCreateRunInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationRunJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsCreateRun(string $projectId, string $automationId, \Voidhash\Generated\Core\Model\CreateAutomationRunBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsCreateRun($projectId, $automationId, $requestBody), $fetch);
    }
    /**
     * Reads a run with each visit of a step so far, in order. Fails with `not_found` (`automation_run_not_found`) when the project has no such run.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $runId The run's id, `auto_run_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetRunBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetRunUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetRunForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetRunNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsGetRunInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationRunWithStepsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsGetRun(string $projectId, string $runId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsGetRun($projectId, $runId), $fetch);
    }
    /**
     * Takes a person out of a flow. Fails with `conflict` (`automation_run_finished`) for a run that already finished.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $runId The run's id, `auto_run_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCancelRunBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCancelRunUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCancelRunForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCancelRunNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCancelRunConflictException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsCancelRunInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationRunJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsCancelRun(string $projectId, string $runId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsCancelRun($projectId, $runId), $fetch);
    }
    /**
     * Tries a failed run again from the step it failed at. Fails with `conflict` (`automation_run_not_retryable`) for a run that did not fail.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $runId The run's id, `auto_run_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AutomationsRetryRunBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsRetryRunUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsRetryRunForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsRetryRunNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsRetryRunConflictException
     * @throws \Voidhash\Generated\Core\Exception\AutomationsRetryRunInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AutomationRunJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function automationsRetryRun(string $projectId, string $runId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AutomationsRetryRun($projectId, $runId), $fetch);
    }
    /**
     * Lists the changes made to the project's configuration, newest first, optionally only those of one `entityType`, `entityId` or `parentEntityId`. Needs permission to read the project's audit log (`project:audit:read`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "entityType"?: string, //Only entries about this kind of entity, such as `product`, `feature_flag` or `api_key`.
     *    "entityId"?: string, //Only entries about the entity with this id.
     *    "parentEntityId"?: string, //Only entries about entities that belong to this one, such as every build of a flow.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AuditLogListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AuditLogListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AuditLogListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AuditLogListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AuditLogListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAuditLogGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function auditLogList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AuditLogList($projectId, $queryParameters), $fetch);
    }
    /**
     * Lists the organization's members with their roles.
     * @param string $organizationId The organization's id, `org_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1OrganizationsOrganizationIdMembersGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationMembersList(string $organizationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationMembersList($organizationId, $queryParameters), $fetch);
    }
    /**
     * Adds a person who already has a Voidhash account to the organization as a `member`, and returns their membership. Adding someone who is already a member keeps their role. Fails with `invalid_request` (`invitee_has_no_account`) when no account has verified the email; invite them instead. An app limited to reading cannot add members.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\InviteOrganizationMemberBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationMemberJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationMembersCreate(string $organizationId, \Voidhash\Generated\Core\Model\InviteOrganizationMemberBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationMembersCreate($organizationId, $requestBody), $fetch);
    }
    /**
     * Removes a member from the organization. Fails with `permission_denied` (`permission_denied`) for the owner, the last administrator and directory-managed members, who cannot be removed. An app limited to reading cannot remove members.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $memberId The membership's id, `member_...`; not the person's `user_...` id.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationMembersDelete(string $organizationId, string $memberId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationMembersDelete($organizationId, $memberId), $fetch);
    }
    /**
     * Reads one membership. Fails with `not_found` (`member_not_found`) when it is not in this organization.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $memberId The membership's id, `member_...`; not the person's `user_...` id.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationMemberJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationMembersGet(string $organizationId, string $memberId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationMembersGet($organizationId, $memberId), $fetch);
    }
    /**
     * Changes a member's role to `member` or `admin`. The owner's role cannot change here, the last administrator cannot be demoted, and a directory-managed member's role comes from their directory groups. Fails with `permission_denied` (`permission_denied`) for any of these. An app limited to reading cannot change roles.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $memberId The membership's id, `member_...`; not the person's `user_...` id.
     * @param \Voidhash\Generated\Core\Model\UpdateOrganizationMemberBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationMembersUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationMemberJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationMembersUpdate(string $organizationId, string $memberId, \Voidhash\Generated\Core\Model\UpdateOrganizationMemberBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationMembersUpdate($organizationId, $memberId, $requestBody), $fetch);
    }
    /**
     * Lists the organization's pending invitations: not yet accepted, revoked or expired, and sent by someone who can still invite people to the organization.
     * @param string $organizationId The organization's id, `org_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1OrganizationsOrganizationIdInvitationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationInvitationsList(string $organizationId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationInvitationsList($organizationId, $queryParameters), $fetch);
    }
    /**
     * Invites an email address to join as a `member` (the default) or `admin`, and emails them the link, which this response also returns. Inviting an address again replaces its pending invitation. Fails with `conflict` (`already_member`) when that person already belongs to the organization, and with `rate_limited` (`invitation_limit_reached`) once the organization sent 50 invitations, or you sent 100, in the last 24 hours; revoked invitations count. An app limited to reading cannot invite.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\CreateOrganizationInvitationBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsCreateTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationInvitationWithUrlJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationInvitationsCreate(string $organizationId, \Voidhash\Generated\Core\Model\CreateOrganizationInvitationBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationInvitationsCreate($organizationId, $requestBody), $fetch);
    }
    /**
     * Revokes a pending invitation, so its link stops working. Fails with `conflict` (`invitation_accepted`) when it was already accepted. An app limited to reading cannot revoke invitations.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $invitationId The invitation's id, `inv_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationInvitationsDelete(string $organizationId, string $invitationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationInvitationsDelete($organizationId, $invitationId), $fetch);
    }
    /**
     * Reads one pending invitation. Fails with `not_found` (`invitation_not_found`) once it is accepted, revoked or expired, or once whoever sent it can no longer invite people to the organization.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $invitationId The invitation's id, `inv_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\OrganizationInvitationsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\OrganizationInvitationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function organizationInvitationsGet(string $organizationId, string $invitationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\OrganizationInvitationsGet($organizationId, $invitationId), $fetch);
    }
    /**
     * Reads the person's notice language, per category which channels deliver the organization's notices, which channels are on, and per event of their own (an agent asks them, a chat finishes, a mention) the channels it is sent on.
     * @param string $organizationId The organization's id, `org_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\NoticesGetPreferencesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\NoticesGetPreferencesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\NoticesGetPreferencesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\NoticesGetPreferencesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\NoticesGetPreferencesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\NoticePreferencesJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function noticesGetPreferences(string $organizationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\NoticesGetPreferences($organizationId), $fetch);
    }
    /**
     * Changes which channels deliver each category of the organization's notices, which channels are on, which channels each of the person's own events is sent on, and the person's notice language, which applies in every organization; returns the preferences. Billing, legal and security notices cannot be muted. Fails with `invalid_request` (`notice_category_mandatory`) when turning one off, and with `invalid_request` (`notification_channel_not_offered`) for a channel an event is not sent on.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateNoticePreferencesBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\NoticePreferencesJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function noticesUpdatePreferences(string $organizationId, \Voidhash\Generated\Core\Model\UpdateNoticePreferencesBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\NoticesUpdatePreferences($organizationId, $requestBody), $fetch);
    }
    /**
     * Lists a folder's contents (the top level without `parentId`), folders first and then by name. `sort=recent` lists every board, dashboard and report by last change instead, `kind` every file of one kind wherever it is, `search` files by part of their name, and `isArchived=true` lists the trash. Fails with `not_found` (`file_not_found`) for a folder that isn't there or is in the trash.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "parentId"?: string,
     *    "kind"?: string,
     *    "isArchived"?: string,
     *    "sort"?: string,
     *    "search"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FilesListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FilesListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FilesListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FilesListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FilesListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\FilesListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdFilesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function filesList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FilesList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a folder, board, dashboard or report (`kind`), at the top level or inside the folder `parentId`. A new board starts with the columns Backlog, Todo, In progress and Done; a new dashboard or report starts empty, with the variables Range (the last 30 days) and Compare (the period before). `reports.*` then writes what is in a report. Fails with `conflict` (`file_conflict`) when `parentId` isn't a folder.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateFileBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FilesCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FilesCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FilesCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FilesCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FilesCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\FilesCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\FilesCreateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FileEntryJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function filesCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateFileBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FilesCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes something in the trash for good, with everything inside it. Only a person, signed in to Voidhash, can do this: an app or bot acting for them fails with `permission_denied`. Something not in the trash fails with `conflict` (`file_conflict`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FilesDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FilesDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FilesDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FilesDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FilesDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\FilesDeleteInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\FilesDeleteServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function filesDelete(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FilesDelete($projectId, $fileId), $fetch);
    }
    /**
     * Reads a folder or file, with the folders above it. Something in the trash, or inside a folder that is, answers `not_found` (`file_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FilesGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FilesGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FilesGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FilesGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FilesGetInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\FilesGetServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FileWithPathJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function filesGet(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FilesGet($projectId, $fileId), $fetch);
    }
    /**
     * Renames a folder or file, or moves it to another folder; `parentId: null` moves it to the top level. Fails with `conflict` (`file_conflict`) when a folder would move into itself.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId
     * @param \Voidhash\Generated\Core\Model\UpdateFileBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FilesUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FilesUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FilesUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FilesUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FilesUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\FilesUpdateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\FilesUpdateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FileEntryJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function filesUpdate(string $projectId, string $fileId, \Voidhash\Generated\Core\Model\UpdateFileBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FilesUpdate($projectId, $fileId, $requestBody), $fetch);
    }
    /**
     * Moves a folder or file to the trash, with everything inside it. After 30 days there it is deleted for good. A bot can only do this to what it created (`permission_denied`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FilesArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FilesArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FilesArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FilesArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FilesArchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\FilesArchiveInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\FilesArchiveServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FileEntryJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function filesArchive(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FilesArchive($projectId, $fileId), $fetch);
    }
    /**
     * Takes a folder or file out of the trash. It goes back where it was, or to the top level when that folder is in the trash too.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FilesUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FilesUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FilesUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FilesUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FilesUnarchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\FilesUnarchiveInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\FilesUnarchiveServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FileEntryJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function filesUnarchive(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FilesUnarchive($projectId, $fileId), $fetch);
    }
    /**
     * Lists the project's assets, newest first. `kind` keeps one kind, `search` those whose name contains it, and `url` the one served from that URL.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "kind"?: string, //Only assets of this kind: `image`, `video`, `font` or `document`.
     *    "search"?: string, //Only assets whose name contains this, matched without regard to case.
     *    "url"?: string, //Only the asset served from exactly this URL, such as an image a task description shows.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AssetsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AssetsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AssetsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AssetsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AssetsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAssetsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function assetsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AssetsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Adds an uploaded file to the project's library once its bytes are checked. Only whoever started the upload can finish it, and finishing it again answers the same asset. Fails with `not_found` (`upload_not_found`) for an upload the project does not have or someone else started, `conflict` (`upload_incomplete`) while the file has not reached storage, is still being checked, or was refused or expired before (`message` says which), `invalid_request` (`invalid_file`) for a file that is not what it was said to be, `conflict` (`asset_limit_reached`) when the library is full, and `unavailable` (`file_storage_unavailable`). Needs `project:files:write`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAssetBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AssetJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function assetsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAssetBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AssetsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Reads one asset, with the public URL it is served from. Fails with `not_found` (`asset_not_found`) for an id the project has no asset under.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $assetId The asset's id, `asset_...` or `pw_asset_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AssetJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function assetsGet(string $projectId, string $assetId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AssetsGet($projectId, $assetId), $fetch);
    }
    /**
     * Shows an image asset as a model can look at it: upright, at most 1568 pixels on its longest side, as base64 JPEG. Fails with `not_found` (`asset_not_found`), `invalid_request` (`image_unreadable`) for an asset that is not a JPEG, PNG, WebP or GIF image, and `invalid_request` (`image_too_large`) for one over 30 MB.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $assetId The asset's id, `asset_...` or `pw_asset_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetPreviewBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetPreviewUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetPreviewForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetPreviewNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AssetsGetPreviewInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ImagePreviewJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function assetsGetPreview(string $projectId, string $assetId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AssetsGetPreview($projectId, $assetId), $fetch);
    }
    /**
     * Starts adding a file to the project's library. The answer describes the request that sends the file straight to storage; send it, then create the asset from the upload. Nothing is added before that. A person, or an app acting as one, can upload; a secret key cannot. Fails with `invalid_request` (`invalid_file`) for a type or size the library does not take, `conflict` (`idempotency_key_reused`) for a key already used for another file, `conflict` (`upload_finished`) for one whose file has been added or refused, `conflict` (`unfinished_upload_limit_reached`) when too many uploads to the project were started and not finished, `unavailable` (`file_storage_unavailable`), and `permission_denied` (`permission_denied`) without permission to change the project's files. Needs `project:files:write`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAssetUploadBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string, //Names this upload, up to 128 characters, so sending the request again answers the same upload instead of starting another.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUploadBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUploadUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUploadForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUploadNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUploadConflictException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUploadInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AssetsCreateUploadServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AssetUploadJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function assetsCreateUpload(string $projectId, \Voidhash\Generated\Core\Model\CreateAssetUploadBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AssetsCreateUpload($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Lists who can be assigned to a task or mentioned in a comment: the members of the project's organization, then the bots added to the project. A person's own assistant bot isn't here: it acts as that person.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ParticipantsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ParticipantsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ParticipantsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ParticipantsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ParticipantsListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ParticipantsListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdParticipantsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function participantsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ParticipantsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads a board's columns, with how many tasks each holds, and its labels. `boards.listTasks` reads the tasks.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsGet(string $projectId, string $boardId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsGet($projectId, $boardId), $fetch);
    }
    /**
     * Lists a board's tasks in board order, narrowed by column, assignee, label, priority or text. Archived tasks are listed only with `isArchived=true`, and then only they are.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "columnId"?: string,
     *    "assignee"?: string,
     *    "labelId"?: string,
     *    "priority"?: string,
     *    "isArchived"?: string,
     *    "text"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsListTasksBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsListTasksUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsListTasksForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsListTasksNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsListTasksInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsListTasksServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdBoardsBoardIdTasksGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsListTasks(string $projectId, string $boardId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsListTasks($projectId, $boardId, $queryParameters), $fetch);
    }
    /**
     * Adds a task to the end of a column, the board's first when `columnId` is left out. Repeating a create with the same `Idempotency-Key` header returns the first task instead of adding another. Keys are kept per project: a key whose task is not on this board (made on another board, or deleted since) fails with `conflict` (`idempotency_key_reused`). Assignees must be members of the project's organization or bots added to the project (`assignee_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param \Voidhash\Generated\Core\Model\CreateBoardTaskBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string,
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateTaskBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateTaskUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateTaskForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateTaskNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateTaskConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateTaskInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateTaskServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardTaskJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsCreateTask(string $projectId, string $boardId, \Voidhash\Generated\Core\Model\CreateBoardTaskBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsCreateTask($projectId, $boardId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Reads one task, archived or not.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $taskId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetTaskBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetTaskUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetTaskForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetTaskNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetTaskInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsGetTaskServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardTaskJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsGetTask(string $projectId, string $boardId, string $taskId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsGetTask($projectId, $boardId, $taskId), $fetch);
    }
    /**
     * Changes a task in one write: its title, description, assignees, labels, priority and due date, and moves it with `columnId`, `afterTaskId` or `beforeTaskId`. `assignees` and `labelIds` replace the current ones.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $taskId
     * @param \Voidhash\Generated\Core\Model\UpdateBoardTaskBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateTaskBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateTaskUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateTaskForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateTaskNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateTaskConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateTaskInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateTaskServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardTaskJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsUpdateTask(string $projectId, string $boardId, string $taskId, \Voidhash\Generated\Core\Model\UpdateBoardTaskBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsUpdateTask($projectId, $boardId, $taskId, $requestBody), $fetch);
    }
    /**
     * Takes a task off the board. It keeps its comments and can come back with `boards.unarchiveTask`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $taskId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsArchiveTaskBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsArchiveTaskUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsArchiveTaskForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsArchiveTaskNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsArchiveTaskConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsArchiveTaskInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsArchiveTaskServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardTaskJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsArchiveTask(string $projectId, string $boardId, string $taskId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsArchiveTask($projectId, $boardId, $taskId), $fetch);
    }
    /**
     * Brings an archived task back to the board.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $taskId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsUnarchiveTaskBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUnarchiveTaskUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUnarchiveTaskForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUnarchiveTaskNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUnarchiveTaskConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUnarchiveTaskInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUnarchiveTaskServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardTaskJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsUnarchiveTask(string $projectId, string $boardId, string $taskId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsUnarchiveTask($projectId, $boardId, $taskId), $fetch);
    }
    /**
     * Adds a column, at the end or right after `afterColumnId`. `kind` says what being in it means: `backlog`, `todo`, `in_progress`, `done` or `canceled`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param \Voidhash\Generated\Core\Model\CreateBoardColumnBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateColumnBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateColumnUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateColumnForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateColumnNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateColumnConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateColumnInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateColumnServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardColumnJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsCreateColumn(string $projectId, string $boardId, \Voidhash\Generated\Core\Model\CreateBoardColumnBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsCreateColumn($projectId, $boardId, $requestBody), $fetch);
    }
    /**
     * Deletes a column, moving its tasks to the column `moveTasksTo`. A board's last column can't be deleted, since there would be nowhere to move them.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $columnId
     * @param array{
     *    "moveTasksTo": string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteColumnBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteColumnUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteColumnForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteColumnNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteColumnConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteColumnInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteColumnServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsDeleteColumn(string $projectId, string $boardId, string $columnId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsDeleteColumn($projectId, $boardId, $columnId, $queryParameters), $fetch);
    }
    /**
     * Renames a column, changes its `kind`, or moves it to right after `afterColumnId`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $columnId
     * @param \Voidhash\Generated\Core\Model\UpdateBoardColumnBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateColumnBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateColumnUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateColumnForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateColumnNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateColumnConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateColumnInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateColumnServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardColumnJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsUpdateColumn(string $projectId, string $boardId, string $columnId, \Voidhash\Generated\Core\Model\UpdateBoardColumnBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsUpdateColumn($projectId, $boardId, $columnId, $requestBody), $fetch);
    }
    /**
     * Adds a label to the board.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param \Voidhash\Generated\Core\Model\CreateBoardLabelBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateLabelBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateLabelUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateLabelForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateLabelNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateLabelConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateLabelInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsCreateLabelServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardLabelJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsCreateLabel(string $projectId, string $boardId, \Voidhash\Generated\Core\Model\CreateBoardLabelBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsCreateLabel($projectId, $boardId, $requestBody), $fetch);
    }
    /**
     * Deletes a label and takes it off every task.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $labelId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteLabelBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteLabelUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteLabelForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteLabelNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteLabelConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteLabelInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsDeleteLabelServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsDeleteLabel(string $projectId, string $boardId, string $labelId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsDeleteLabel($projectId, $boardId, $labelId), $fetch);
    }
    /**
     * Renames or recolors a label.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $boardId
     * @param string $labelId
     * @param \Voidhash\Generated\Core\Model\UpdateBoardLabelBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateLabelBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateLabelUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateLabelForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateLabelNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateLabelConflictException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateLabelInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\BoardsUpdateLabelServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\BoardLabelJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function boardsUpdateLabel(string $projectId, string $boardId, string $labelId, \Voidhash\Generated\Core\Model\UpdateBoardLabelBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\BoardsUpdateLabel($projectId, $boardId, $labelId, $requestBody), $fetch);
    }
    /**
     * Reads a report: its body as Markdown, and its insights, each with its whole query and where the body shows it. A report has no controls of its own. Fails with `not_found` (`report_not_found`) for a report that isn't there, is in the trash, or is another kind of file, and `unavailable` (`reports_unavailable`) when reports can't be reached on this deployment.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $reportId The report's id: its file's id in Files, `file_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReportsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReportsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReportsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReportsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReportsGetInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ReportsGetServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReportJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function reportsGet(string $projectId, string $reportId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReportsGet($projectId, $reportId), $fetch);
    }
    /**
     * Writes a report's body, whole with `content` or in parts with `contentEdits`. A report is live and has no controls; a number or chart in it can show a period of its own with `@RANGE` at the end of its token. Everything the request carries is checked before anything is written. Blocks the write leaves as they were keep their place, so people typing elsewhere in the report aren't disturbed. Fails with `invalid_request` (`invalid_body`, `unknown_report_insight`, `unknown_value_show`, `invalid_report_period`, `report_too_long`, `report_block_too_large`, `report_text_not_found`, `report_text_not_unique` or `report_content_ambiguous`) for a field it doesn't know, a body naming an insight the report doesn't have (add it with `reports.createInsight` first), an inline value saying what none says, a token over a period that isn't one (a period is a named range such as `last_30d`, days such as `2025-01-01..2025-12-31`, or `2025`, `2025-10`, `2025-11-12`), a body too long, an edit's `oldText` that isn't there exactly once, or neither or both of `content` and `contentEdits`, with `param` naming the field or edit. A long body is written in several steps: `unavailable` (`report_partly_written`) or `conflict` (`report_write_incomplete` or `report_changed_while_writing`) mean only part of it was, and sending the same `content` again finishes it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $reportId The report's id: its file's id in Files, `file_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReportJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function reportsUpdate(string $projectId, string $reportId, \Voidhash\Generated\Core\Model\UpdateReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReportsUpdate($projectId, $reportId, $requestBody), $fetch);
    }
    /**
     * Adds an insight to a report, which nothing shows until the body places it with `<#insight:ID>` or `<#value:ID>` (`reports.update`). Give its query as `insight`, or a built-in chart as `chart`. An insight covers the last 30 days and compares with the period before unless it says otherwise: `range` for other days, `compare: false` for no comparison, `comparison: previous_year` or fixed days in `comparisonRange` for another one. A report has no controls, so what it shows is exactly what its insights and the body's tokens say; one number or chart is put on another period with `@RANGE` on its token, the insight unchanged. The answer holds the query as stored, with what was left out filled in. Fails with `invalid_request` (`invalid_body`, `insight_definition_missing` or `insight_definition_ambiguous`) for a field it doesn't know (named in the message), or neither or both of `insight` and `chart`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $reportId The report's id: its file's id in Files, `file_...`.
     * @param \Voidhash\Generated\Core\Model\CreateReportInsightBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReportsCreateInsightBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReportsCreateInsightUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReportsCreateInsightForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReportsCreateInsightNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReportsCreateInsightConflictException
     * @throws \Voidhash\Generated\Core\Exception\ReportsCreateInsightInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ReportsCreateInsightServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReportInsightJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function reportsCreateInsight(string $projectId, string $reportId, \Voidhash\Generated\Core\Model\CreateReportInsightBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReportsCreateInsight($projectId, $reportId, $requestBody), $fetch);
    }
    /**
     * Takes an insight out of a report, with every `<#insight:ID>` block and `<#value:ID>` value of the body that shows it. Fails with `not_found` (`report_insight_not_found`) for an insight the report doesn't have.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $reportId The report's id: its file's id in Files, `file_...`.
     * @param string $insightId The insight's id, from the report's `insights`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReportsDeleteInsightBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReportsDeleteInsightUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReportsDeleteInsightForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReportsDeleteInsightNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReportsDeleteInsightConflictException
     * @throws \Voidhash\Generated\Core\Exception\ReportsDeleteInsightInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ReportsDeleteInsightServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function reportsDeleteInsight(string $projectId, string $reportId, string $insightId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReportsDeleteInsight($projectId, $reportId, $insightId), $fetch);
    }
    /**
     * Changes an insight's title or what it asks. A query or chart replaces the one it had whole, filled in as a new one is: a field left out takes its default (the last 30 days, compared with the period before) rather than keeping its stored value, so send every field to keep; what `reports.get` answers for it holds every field and stores the same again. Its kind stays. Fails with `not_found` (`report_insight_not_found`) for an insight the report doesn't have, and `invalid_request` (`invalid_body` or `insight_kind_fixed`) for a field it doesn't know or a query of the other kind.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $reportId The report's id: its file's id in Files, `file_...`.
     * @param string $insightId The insight's id, from the report's `insights`.
     * @param \Voidhash\Generated\Core\Model\UpdateReportInsightBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInsightBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInsightUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInsightForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInsightNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInsightConflictException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInsightInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ReportsUpdateInsightServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ReportInsightJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function reportsUpdateInsight(string $projectId, string $reportId, string $insightId, \Voidhash\Generated\Core\Model\UpdateReportInsightBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ReportsUpdateInsight($projectId, $reportId, $insightId, $requestBody), $fetch);
    }
    /**
     * Lists one thing's comments, oldest first. Fails with `invalid_request` (`comment_subject_invalid`) for a subject type that can't have comments, and `not_found` (`comment_subject_not_found`) for something that isn't there.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "subjectType": string,
     *    "subjectId": string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CommentsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CommentsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CommentsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CommentsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CommentsListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\CommentsListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdCommentsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function commentsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CommentsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Adds a comment as the caller. Mention someone by writing `<@user:abc>` or `<@bot:key>` in `body`, with an id from `participants.list`; a mention of anyone else stays as text and reaches no one.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateCommentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CommentsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CommentsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CommentsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CommentsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CommentsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\CommentsCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\CommentsCreateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CommentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function commentsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateCommentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CommentsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a comment, and its replies when it starts a thread. Its author can, and whoever may manage the organization (`permission_denied`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $commentId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CommentsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CommentsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CommentsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CommentsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CommentsDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\CommentsDeleteInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\CommentsDeleteServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function commentsDelete(string $projectId, string $commentId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CommentsDelete($projectId, $commentId), $fetch);
    }
    /**
     * Changes a comment. Only its author can (`permission_denied`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $commentId
     * @param \Voidhash\Generated\Core\Model\UpdateCommentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CommentsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CommentsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CommentsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CommentsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CommentsUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\CommentsUpdateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\CommentsUpdateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CommentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function commentsUpdate(string $projectId, string $commentId, \Voidhash\Generated\Core\Model\UpdateCommentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CommentsUpdate($projectId, $commentId, $requestBody), $fetch);
    }
    /**
     * Takes the caller's reaction with one emoji off a comment.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $commentId
     * @param string $emoji
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CommentsRemoveReactionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CommentsRemoveReactionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CommentsRemoveReactionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CommentsRemoveReactionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CommentsRemoveReactionConflictException
     * @throws \Voidhash\Generated\Core\Exception\CommentsRemoveReactionInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\CommentsRemoveReactionServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function commentsRemoveReaction(string $projectId, string $commentId, string $emoji, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CommentsRemoveReaction($projectId, $commentId, $emoji), $fetch);
    }
    /**
     * Reacts to a comment as the caller with one emoji (URL-encoded); reacting again with it changes nothing. Anything but an emoji fails with `invalid_request`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $commentId
     * @param string $emoji
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\CommentsAddReactionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CommentsAddReactionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CommentsAddReactionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CommentsAddReactionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CommentsAddReactionConflictException
     * @throws \Voidhash\Generated\Core\Exception\CommentsAddReactionInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\CommentsAddReactionServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\CommentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function commentsAddReaction(string $projectId, string $commentId, string $emoji, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\CommentsAddReaction($projectId, $commentId, $emoji), $fetch);
    }
    /**
     * Lists who follows one thing, earliest first, and why.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "subjectType": string,
     *    "subjectId": string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdSubscriptionsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function subscriptionsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SubscriptionsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Stops following something as the caller, until they are mentioned in it or assigned it again.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $subjectType
     * @param string $subjectId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsRemoveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsRemoveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsRemoveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsRemoveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsRemoveConflictException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsRemoveInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsRemoveServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function subscriptionsRemove(string $projectId, string $subjectType, string $subjectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SubscriptionsRemove($projectId, $subjectType, $subjectId), $fetch);
    }
    /**
     * Follows something as the caller, whatever they chose before. `subjectId` is URL-encoded.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $subjectType
     * @param string $subjectId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsAddBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsAddUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsAddForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsAddNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsAddConflictException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsAddInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\SubscriptionsAddServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SubscriptionJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function subscriptionsAdd(string $projectId, string $subjectType, string $subjectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SubscriptionsAdd($projectId, $subjectType, $subjectId), $fetch);
    }
    /**
     * Lists one thing's activity, oldest first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "subjectType": string,
     *    "subjectId": string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ActivityListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ActivityListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ActivityListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ActivityListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ActivityListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\ActivityListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdActivityGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function activityList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ActivityList($projectId, $queryParameters), $fetch);
    }
    /**
     * Lists the caller's inbox, latest first. It holds what they're assigned, where they're mentioned and what changes on what they follow in the project, and the organization's notices addressed to them, which are listed in each of its projects. `isUnread=true` leaves out what they've read, `isArchived=true` lists the archive instead, and `isNotice=true` lists only the notices.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "isUnread"?: string,
     *    "isArchived"?: string,
     *    "isNotice"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\InboxListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\InboxListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\InboxListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\InboxListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\InboxListInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\InboxListServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdInboxGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function inboxList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\InboxList($projectId, $queryParameters), $fetch);
    }
    /**
     * Counts what the caller hasn't read, archived items aside.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\InboxGetUnreadCountBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\InboxGetUnreadCountUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\InboxGetUnreadCountForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\InboxGetUnreadCountNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\InboxGetUnreadCountInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\InboxGetUnreadCountServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\InboxUnreadCountJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function inboxGetUnreadCount(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\InboxGetUnreadCount($projectId), $fetch);
    }
    /**
     * Marks items read, or without `itemIds` the whole inbox, and returns the unread count after.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\MarkInboxReadBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkReadBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkReadUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkReadForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkReadNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkReadConflictException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkReadInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkReadServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\InboxUnreadCountJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function inboxMarkRead(string $projectId, \Voidhash\Generated\Core\Model\MarkInboxReadBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\InboxMarkRead($projectId, $requestBody), $fetch);
    }
    /**
     * Marks items unread and returns the unread count after.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\InboxSelectionBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkUnreadBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkUnreadUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkUnreadForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkUnreadNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkUnreadConflictException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkUnreadInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\InboxMarkUnreadServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\InboxUnreadCountJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function inboxMarkUnread(string $projectId, \Voidhash\Generated\Core\Model\InboxSelectionBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\InboxMarkUnread($projectId, $requestBody), $fetch);
    }
    /**
     * Archives items, which also marks them read, and returns the unread count after. Anything new about an item brings it back, except a notice, which stays archived.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\InboxSelectionBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\InboxArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\InboxArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\InboxArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\InboxArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\InboxArchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\InboxArchiveInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\InboxArchiveServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\InboxUnreadCountJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function inboxArchive(string $projectId, \Voidhash\Generated\Core\Model\InboxSelectionBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\InboxArchive($projectId, $requestBody), $fetch);
    }
    /**
     * Brings archived items back to the inbox and returns the unread count after. They stay read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\InboxSelectionBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\InboxUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\InboxUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\InboxUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\InboxUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\InboxUnarchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\InboxUnarchiveInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\InboxUnarchiveServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\InboxUnreadCountJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function inboxUnarchive(string $projectId, \Voidhash\Generated\Core\Model\InboxSelectionBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\InboxUnarchive($projectId, $requestBody), $fetch);
    }
    /**
     * Lists the agent projects the caller reaches, the earliest first; `key` keeps the one with that key, and `isArchived=true` lists the archived ones.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "key"?: string, //Only the agent project with this key.
     *    "isArchived"?: string, //`true` lists the archived agent projects instead. Defaults to `false`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAgentProjectsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads an agent project, with its board's id, which `boards.*` then work on; the board is made the first time anyone opens it. Fails with `not_found` (`agent_project_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $agentProjectId The agent project's id, `ap_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectsGet(string $projectId, string $agentProjectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectsGet($projectId, $agentProjectId), $fetch);
    }
    /**
     * Lists a folder of one space of an agent project (the top without `parentId`, the `project` space without `space`), folders first and then by name; `isArchived=true` lists the space's trash. Fails with `not_found` (`agent_project_not_found`) for an agent project the caller doesn't reach, and (`agent_project_file_not_found`) for a folder that isn't there or is in the trash.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "agentProjectId": string, //The agent project whose files to list, `ap_...`.
     *    "space"?: string,
     *    "parentId"?: string, //The folder to list; the top of the space without it.
     *    "isArchived"?: string, //`true` lists the space's trash instead. Defaults to `false`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAgentProjectFilesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesList($projectId, $queryParameters), $fetch);
    }
    /**
     * Makes a folder, or a text file with `content` (`kind: file`), at the top of a space or inside the folder `parentId`. Fails with `invalid_request` (`invalid_agent_project_file`) for a name that can't be used, a file without `content` or a folder with it, and `conflict` (`agent_project_file_conflict`) for a name already in that folder or an agent project that holds as many files as it may.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAgentProjectFileBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectFileJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAgentProjectFileBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes something in the trash for good, with everything inside it. Something not in the trash fails with `conflict` (`agent_project_file_conflict`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId The file's id, `apf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesDelete(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesDelete($projectId, $fileId), $fetch);
    }
    /**
     * Reads a folder or file, in the trash too, with the folders above it. Fails with `not_found` (`agent_project_file_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId The file's id, `apf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectFileWithPathJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesGet(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesGet($projectId, $fileId), $fetch);
    }
    /**
     * Renames a folder or file, or moves it to another folder of its space; `parentId: null` moves it to the top. Fails with `conflict` (`agent_project_file_conflict`) for a name already there or a folder moved into itself.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId The file's id, `apf_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateAgentProjectFileBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectFileJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesUpdate(string $projectId, string $fileId, \Voidhash\Generated\Core\Model\UpdateAgentProjectFileBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesUpdate($projectId, $fileId, $requestBody), $fetch);
    }
    /**
     * Moves a folder or file to its space's trash, with everything inside it.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId The file's id, `apf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesArchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectFileJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesArchive(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesArchive($projectId, $fileId), $fetch);
    }
    /**
     * Takes a folder or file out of the trash, back where it was, or to the top of its space when that folder is in the trash too. Fails with `conflict` (`agent_project_file_conflict`) when something of its name is there now.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId The file's id, `apf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUnarchiveConflictException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesUnarchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectFileJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesUnarchive(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesUnarchive($projectId, $fileId), $fetch);
    }
    /**
     * Reads a file's content: its text, for a text file of at most 1 MB, and a link to its bytes valid for five minutes. A folder, or a file in the trash, fails with `not_found` (`agent_project_file_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId The file's id, `apf_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetContentBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetContentUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetContentForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetContentNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesGetContentInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectFileContentJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesGetContent(string $projectId, string $fileId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesGetContent($projectId, $fileId), $fetch);
    }
    /**
     * Replaces a text file's content, moving its revision on by one. With `expectedRevision`, nothing is written when the file has moved on since (`conflict`, `agent_project_file_conflict`). A file that isn't text fails with `invalid_request` (`invalid_agent_project_file`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fileId The file's id, `apf_...`.
     * @param \Voidhash\Generated\Core\Model\SetAgentProjectFileContentBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesSetContentBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesSetContentUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesSetContentForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesSetContentNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesSetContentConflictException
     * @throws \Voidhash\Generated\Core\Exception\AgentProjectFilesSetContentInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AgentProjectFileJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function agentProjectFilesSetContent(string $projectId, string $fileId, \Voidhash\Generated\Core\Model\SetAgentProjectFileContentBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AgentProjectFilesSetContent($projectId, $fileId, $requestBody), $fetch);
    }
    /**
     * Lists the person's connected apps that still work, most recently used first. Only a person can list them.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1MeConnectedAppsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function connectedAppsList(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ConnectedAppsList($queryParameters), $fetch);
    }
    /**
     * Disconnects an app: a CLI's key is deleted, and an MCP client must sign in again. Only the person signed in to the dashboard can. Fails with `permission_denied` (`dashboard_session_required`) for any other credential. Fails with `not_found` (`connected_app_not_found`) when the app is no longer connected.
     * @param string $connectedAppId The connected app's id, a UUID, as `GET /me/connected-apps` lists it.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function connectedAppsDelete(string $connectedAppId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ConnectedAppsDelete($connectedAppId), $fetch);
    }
    /**
     * Reads one of the person's connected apps. Fails with `not_found` (`connected_app_not_found`) when it was disconnected or is someone else's.
     * @param string $connectedAppId The connected app's id, a UUID, as `GET /me/connected-apps` lists it.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ConnectedAppJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function connectedAppsGet(string $connectedAppId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ConnectedAppsGet($connectedAppId), $fetch);
    }
    /**
     * Limits a connected app to reading, or lifts the limit. Only the person signed in to the dashboard can. Fails with `permission_denied` (`dashboard_session_required`) for any other credential. Fails with `not_found` (`connected_app_not_found`) when the app is no longer connected.
     * @param string $connectedAppId The connected app's id, a UUID, as `GET /me/connected-apps` lists it.
     * @param \Voidhash\Generated\Core\Model\UpdateConnectedAppBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ConnectedAppsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ConnectedAppJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function connectedAppsUpdate(string $connectedAppId, \Voidhash\Generated\Core\Model\UpdateConnectedAppBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ConnectedAppsUpdate($connectedAppId, $requestBody), $fetch);
    }
    /**
     * Reads what the project does with requests that name an identified person without proving who they are, and the public keys that verify identity tokens. A person changes both in Studio.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\IdentityVerificationJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function identityVerificationGet(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\IdentityVerificationGet($projectId), $fetch);
    }
    /**
     * Counts the apps' requests for identified people by whether they carried a valid identity token, in total and for each app version, so you can tell when `enforce` is safe. Requests are counted while the mode is `report` or `enforce`, and kept for 30 days; the latest can take a few seconds to show.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "days"?: int, //How many UTC days to count, today included, from 1 to 30. Defaults to 7.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetStatsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetStatsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetStatsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetStatsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\IdentityVerificationGetStatsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\IdentityVerificationStatsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function identityVerificationGetStats(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\IdentityVerificationGetStats($projectId, $queryParameters), $fetch);
    }
    /**
     * Lists the project's tracking domains, oldest first.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdTrackingDomainsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function trackingDomainsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\TrackingDomainsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Claims a subdomain, such as `t.example.com`, for the project and returns the DNS records to create. The domain starts serving once its DNS proves it belongs to the project; one that does not within seven days is removed. A project has at most five. Fails with `invalid_request` (`invalid_tracking_domain`) for a hostname that cannot be used, one the project already has, or a project at its limit, and with `unavailable` (`tracking_domains_unavailable`) where this deployment does not host tracking domains; proxy the web SDK through your own server there.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateTrackingDomainBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsCreateServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\TrackingDomainJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function trackingDomainsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateTrackingDomainBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\TrackingDomainsCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Stops serving a tracking domain and deletes it. Fails with `internal` when the hosting provider cannot be reached; the domain is kept, so the removal can be retried.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $trackingDomainId The tracking domain's id, `tdom_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function trackingDomainsDelete(string $projectId, string $trackingDomainId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\TrackingDomainsDelete($projectId, $trackingDomainId), $fetch);
    }
    /**
     * Reads one tracking domain and the DNS records it needs.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $trackingDomainId The tracking domain's id, `tdom_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\TrackingDomainJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function trackingDomainsGet(string $projectId, string $trackingDomainId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\TrackingDomainsGet($projectId, $trackingDomainId), $fetch);
    }
    /**
     * Checks the domain's DNS records and certificate now instead of waiting for the next scheduled check, and returns its updated `status`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $trackingDomainId The tracking domain's id, `tdom_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsVerifyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsVerifyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsVerifyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsVerifyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\TrackingDomainsVerifyInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\TrackingDomainJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function trackingDomainsVerify(string $projectId, string $trackingDomainId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\TrackingDomainsVerify($projectId, $trackingDomainId), $fetch);
    }
    /**
     * Reads SDK measurement settings and defaults. Needs project:ads:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionSettings : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionGetSettings(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionGetSettings($projectId), $fetch);
    }
    /**
     * Changes just the fields supplied. Fails with invalid_measurement_settings for an invalid currency or missing revenue threshold. Needs project:ads:manage.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionSettingsPatchBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionUpdateSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionUpdateSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionUpdateSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionUpdateSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionUpdateSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionSettings : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionUpdateSettings(string $projectId, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionSettingsPatchBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionUpdateSettings($projectId, $requestBody), $fetch);
    }
    /**
     * Lists matching installs by record id. A stale cursor fails with invalid_cursor. Needs project:ads:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "hasUninstallEstimate"?: string, //True for installs with an estimated uninstall, false for those without one. Omit for both.
     *    "personId"?: string, //The current person id, including installs recorded before a merge.
     *    "installId"?: string, //The installation UUID generated on first launch.
     *    "platform"?: string, //The app platform, ios or android.
     *    "environment"?: string, //Environment of the SDK key, production or test.
     *    "status"?: string, //Whether a campaign won, Play found no campaign, or attribution is unavailable.
     *    "adNetwork"?: string, //Credited network, up to 32 characters.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionListInstallsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionListInstallsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionListInstallsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionListInstallsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionListInstallsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionInstallsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionListInstalls(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionListInstalls($projectId, $queryParameters), $fetch);
    }
    /**
     * Reads one install. Needs project:ads:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $appInstallId The install record id beginning with inst_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AppInstall : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionGetInstall(string $projectId, string $appInstallId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionGetInstall($projectId, $appInstallId), $fetch);
    }
    /**
     * Explains how a click in 30 days or view in one day earned credit. Needs project:ads:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $appInstallId The install record id beginning with inst_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallDebugBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallDebugUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallDebugForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallDebugNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionGetInstallDebugInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AppInstallDebug : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionGetInstallDebug(string $projectId, string $appInstallId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionGetInstallDebug($projectId, $appInstallId), $fetch);
    }
    /**
     * Lists your team's links, or the ones created in the app, newest first and including archived links. Needs project:ads:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "isCreatedInApp"?: string, //True for the links created in the app, false for your team's own. Defaults to false.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionLinksList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionLinksList($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a short link. Needs project:ads:manage. A reserved code fails with attribution_link_code_taken. Invalid fields fail with invalid_attribution_link.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksPostBody $requestBody
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of up to 255 characters. A retry returns the saved link without repeating the action.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionLink : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionLinksCreate(string $projectId, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksPostBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionLinksCreate($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Reads a link and its click count. Needs project:ads:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $attributionLinkId The link's id, beginning with alink_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionLink : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionLinksGet(string $projectId, string $attributionLinkId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionLinksGet($projectId, $attributionLinkId), $fetch);
    }
    /**
     * Changes the supplied fields, replacing maps and the preview as a whole. Needs project:ads:manage. A link created in the app can't be changed. Invalid fields fail with invalid_attribution_link.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $attributionLinkId The link's id, beginning with alink_.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksAttributionLinkIdPatchBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionLink : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionLinksUpdate(string $projectId, string $attributionLinkId, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksAttributionLinkIdPatchBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionLinksUpdate($projectId, $attributionLinkId, $requestBody), $fetch);
    }
    /**
     * Stops serving a link and reserves its code. Needs project:ads:manage.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $attributionLinkId The link's id, beginning with alink_.
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of up to 255 characters. A retry returns the saved link without repeating the action.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksArchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksArchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksArchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksArchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksArchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionLink : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionLinksArchive(string $projectId, string $attributionLinkId, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionLinksArchive($projectId, $attributionLinkId, $headerParameters), $fetch);
    }
    /**
     * Resumes serving the original code. Needs project:ads:manage.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $attributionLinkId The link's id, beginning with alink_.
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of up to 255 characters. A retry returns the saved link without repeating the action.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUnarchiveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUnarchiveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUnarchiveForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUnarchiveNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUnarchiveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionLink : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionLinksUnarchive(string $projectId, string $attributionLinkId, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionLinksUnarchive($projectId, $attributionLinkId, $headerParameters), $fetch);
    }
    /**
     * Returns the link's QR code as an SVG image. Needs project:ads:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $attributionLinkId The link's id, beginning with alink_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetQrCodeBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetQrCodeUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetQrCodeForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetQrCodeNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksGetQrCodeInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AttributionLinkQrCode : \Psr\Http\Message\ResponseInterface)
     */
    public function attributionLinksGetQrCode(string $projectId, string $attributionLinkId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AttributionLinksGetQrCode($projectId, $attributionLinkId), $fetch);
    }
    /**
     * Reports verified Apple postbacks for the credential's environment. Withheld values are null. Developer copies normally contain only winners. Needs project:ads:read. An invalid range fails with invalid_time_range.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\ApplePostbacksReportPostbacksBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ApplePostbacksReportPostbacksUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ApplePostbacksReportPostbacksForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ApplePostbacksReportPostbacksNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ApplePostbacksReportPostbacksInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function applePostbacksReportPostbacks(string $projectId, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\ApplePostbacksReportPostbacks($projectId, $requestBody), $fetch);
    }
    /**
     * Resolves a short link opened directly by the app.
     * @param \Voidhash\Generated\Core\Model\ApiV1SdkLinksResolvePostBody $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     *    "x-ad-attribution-consent"?: string, //Only granted allows campaign data and deferred link claims.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksResolveBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksResolveUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksResolveTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksResolveInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkLinkResult : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkLinksResolve(\Voidhash\Generated\Core\Model\ApiV1SdkLinksResolvePostBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkLinksResolve($requestBody, $headerParameters), $fetch);
    }
    /**
     * Claims a deferred link once with attribution consent. Only this installation can repeat the claim.
     * @param \Voidhash\Generated\Core\Model\ApiV1SdkLinksClaimPostBody $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     *    "x-ad-attribution-consent"?: string, //Only granted allows campaign data and deferred link claims.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksClaimBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksClaimUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksClaimTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksClaimInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkLinkResult : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkLinksClaim(\Voidhash\Generated\Core\Model\ApiV1SdkLinksClaimPostBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkLinksClaim($requestBody, $headerParameters), $fetch);
    }
    /**
     * Reports that an ad's own link, which is not one of the project's short links, opened the app. Credits the ad with bringing the person back when they already had it.
     * @param \Voidhash\Generated\Core\Model\ApiV1SdkLinksOpenPostBody $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     *    "x-ad-attribution-consent"?: string, //Only granted allows campaign data and deferred link claims.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksOpenBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksOpenUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksOpenTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksOpenInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkLinkOpenResult : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkLinksOpen(\Voidhash\Generated\Core\Model\ApiV1SdkLinksOpenPostBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkLinksOpen($requestBody, $headerParameters), $fetch);
    }
    /**
     * Creates a short link for the person using the app. The same person asking for the same link gets the one they have. Fields beyond these, such as an ad network or a destination, are refused.
     * @param \Voidhash\Generated\Core\Model\SdkCreateLinkInput $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksCreateUnprocessableEntityException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksCreateTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkCreatedLink : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkLinksCreate(\Voidhash\Generated\Core\Model\SdkCreateLinkInput $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkLinksCreate($requestBody, $headerParameters), $fetch);
    }
    /**
     * Redeems a one-time link to a web purchase for the person using the app. The first person to redeem it gets the purchase; asking again as that person answers the same.
     * @param \Voidhash\Generated\Core\Model\ApiV1SdkLinksRedeemPostBody $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksRedeemBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksRedeemUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksRedeemTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkLinksRedeemInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\SdkRedemptionResult : \Psr\Http\Message\ResponseInterface)
     */
    public function sdkLinksRedeem(\Voidhash\Generated\Core\Model\ApiV1SdkLinksRedeemPostBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\SdkLinksRedeem($requestBody, $headerParameters), $fetch);
    }
    /**
     * Lists this project's destinations by id with seven days of delivery counts. Requires project:ads:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsListConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionDestinationsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionDestinationsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Saves a destination, clears its pause and retries recent refusals. Selecting paid Meta events replaces legacy delivery for new charges on this platform. Requires project:ads:manage. Invalid settings return invalid_conversion_destination, encryption_unavailable or google_token_missing.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationKey The network and platform separated by an underscore, such as meta_ios or google_android.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationKeyPutBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdConversionDestination : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionDestinationsUpsert(string $projectId, string $destinationKey, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationKeyPutBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionDestinationsUpsert($projectId, $destinationKey, $requestBody), $fetch);
    }
    /**
     * Deletes the destination and cancels outstanding delivery. Requires project:ads:manage. Missing destinations return conversion_destination_not_found.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationId The destination id, beginning with acdest_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionDestinationsDelete(string $projectId, string $destinationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionDestinationsDelete($projectId, $destinationId), $fetch);
    }
    /**
     * Sends one synthetic install to Meta. Meta may use it for measurement and targeting. Use an isolated dataset. Requires project:ads:manage. Returns test_event_unconfirmed if acceptance is unknown.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationId The destination id, beginning with acdest_.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationIdTestPostBody $requestBody
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of up to 255 characters for this test.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdConversionDestination : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionDestinationsTest(string $projectId, string $destinationId, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationIdTestPostBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionDestinationsTest($projectId, $destinationId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Lists this project's conversion mappings by id with what became of their last seven days of events. Requires project:ads:read. Fails with `invalid_request` (`invalid_cursor`) for a cursor this list did not return.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionMappingsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionMappingsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionMappingsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Sends one of the project's own events to an ad network as a conversion, from now on, through the project's conversion destinations for that network. Each event is sent only if the person allows ad data sharing when it is sent. Enabled unless isEnabled is false. Requires project:ads:manage. Fails with `invalid_request` (`invalid_conversion_mapping`) for a setting the network would refuse, with `conflict` (`conversion_mapping_exists`) when the event is already sent to the network, and with `conflict` (`conversion_mapping_limit_reached`) when the project has 20 mappings.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAdConversionMappingBody $requestBody
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of up to 255 characters. A retry returns the mapping the first request created.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdConversionMapping : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionMappingsCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAdConversionMappingBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionMappingsCreate($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Deletes a conversion mapping and cancels its events that are still waiting. Events already sent stay with the network. Requires project:ads:manage. Fails with `not_found` (`conversion_mapping_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $mappingId The mapping's id, beginning with acmap_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionMappingsDelete(string $projectId, string $mappingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionMappingsDelete($projectId, $mappingId), $fetch);
    }
    /**
     * Reads a conversion mapping with what became of its last seven days of events. Requires project:ads:read. Fails with `not_found` (`conversion_mapping_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $mappingId The mapping's id, beginning with acmap_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdConversionMapping : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionMappingsGet(string $projectId, string $mappingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionMappingsGet($projectId, $mappingId), $fetch);
    }
    /**
     * Changes the supplied settings for events received from now on. A mapping's event and network can't change. Turning a mapping off cancels its events that are still waiting, and turning it on again starts from now. Requires project:ads:manage. Fails with `not_found` (`conversion_mapping_not_found`) and with `invalid_request` (`invalid_conversion_mapping`) for a setting the network would refuse.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $mappingId The mapping's id, beginning with acmap_.
     * @param \Voidhash\Generated\Core\Model\UpdateAdConversionMappingBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdConversionMapping : \Psr\Http\Message\ResponseInterface)
     */
    public function adConversionMappingsUpdate(string $projectId, string $mappingId, \Voidhash\Generated\Core\Model\UpdateAdConversionMappingBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdConversionMappingsUpdate($projectId, $mappingId, $requestBody), $fetch);
    }
    /**
     * Lists the project's website destinations with seven days of delivery counts and reasons. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsListConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdWebConversionDestinationsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function webConversionDestinationsList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebConversionDestinationsList($projectId, $queryParameters), $fetch);
    }
    /**
     * Saves the destination of one website. Payments made before it is turned on, test payments and imports are never sent. While it sends paid charges, Purchases only leaves the chosen payment providers' charges to it. Fails with `invalid_request` (`invalid_web_conversion_destination` or `encryption_unavailable`) and `conflict` (`payment_provider_in_use`) when another website already sends a chosen provider's payments. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationKey The network and the website's host, such as meta_shop.example.com.
     * @param \Voidhash\Generated\Core\Model\WebConversionDestinationSettings $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebConversionDestination : \Psr\Http\Message\ResponseInterface)
     */
    public function webConversionDestinationsUpsert(string $projectId, string $destinationKey, \Voidhash\Generated\Core\Model\WebConversionDestinationSettings $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebConversionDestinationsUpsert($projectId, $destinationKey, $requestBody), $fetch);
    }
    /**
     * Deletes the destination and stops what was waiting to be sent. Fails with `not_found` (`web_conversion_destination_not_found`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationId The destination's id, beginning with wcdest_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function webConversionDestinationsDelete(string $projectId, string $destinationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebConversionDestinationsDelete($projectId, $destinationId), $fetch);
    }
    /**
     * Shows which recent payments the settings would have sent and why others would not. It saves nothing, sends nothing and needs no token. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\WebConversionExplainBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsExplainBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsExplainUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsExplainForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsExplainNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsExplainConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsExplainInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebConversionPreview : \Psr\Http\Message\ResponseInterface)
     */
    public function webConversionDestinationsExplain(string $projectId, \Voidhash\Generated\Core\Model\WebConversionExplainBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebConversionDestinationsExplain($projectId, $requestBody), $fetch);
    }
    /**
     * Reads the event name and id the server uses for one payment, for the browser Pixel to send the same ones so that Meta counts the payment once. Call it from your server, never from the browser. A new payment takes a few seconds to arrive. Fails with `not_found` (`web_conversion_not_found`) until then. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationId The destination's id, beginning with wcdest_.
     * @param string $transactionId The payment's id in Voidhash, or the payment provider's own id of it.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\WebConversionEvent : \Psr\Http\Message\ResponseInterface)
     */
    public function webConversionDestinationsGetEvent(string $projectId, string $destinationId, string $transactionId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\WebConversionDestinationsGetEvent($projectId, $destinationId, $transactionId), $fetch);
    }
    /**
     * Lists the project's measurement scopes by name. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesListConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdMeasurementScopesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adMeasurementScopesList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdMeasurementScopesList($projectId, $queryParameters), $fetch);
    }
    /**
     * Saves the Pixels, apps, hosts and payment providers of one website or app under a name. Fails with `invalid_request` (`invalid_ad_measurement_scope`) for filters that name nothing or a payment provider of another project, and `conflict` (`ad_measurement_scope_name_taken`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAdMeasurementScopeBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdMeasurementScope : \Psr\Http\Message\ResponseInterface)
     */
    public function adMeasurementScopesCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAdMeasurementScopeBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdMeasurementScopesCreate($projectId, $requestBody), $fetch);
    }
    /**
     * Deletes a scope. No data is deleted. Fails with `not_found` (`ad_measurement_scope_not_found`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $scopeId The scope's id, beginning with admscope_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesDeleteBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesDeleteUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesDeleteForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesDeleteNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesDeleteConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesDeleteInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function adMeasurementScopesDelete(string $projectId, string $scopeId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdMeasurementScopesDelete($projectId, $scopeId), $fetch);
    }
    /**
     * Renames a scope or replaces its filters. Fails with `not_found` (`ad_measurement_scope_not_found`). Fails with `invalid_request` (`invalid_ad_measurement_scope`) for filters that name nothing or a payment provider of another project, and `conflict` (`ad_measurement_scope_name_taken`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $scopeId The scope's id, beginning with admscope_.
     * @param \Voidhash\Generated\Core\Model\UpdateAdMeasurementScopeBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdMeasurementScope : \Psr\Http\Message\ResponseInterface)
     */
    public function adMeasurementScopesUpdate(string $projectId, string $scopeId, \Voidhash\Generated\Core\Model\UpdateAdMeasurementScopeBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdMeasurementScopesUpdate($projectId, $scopeId, $requestBody), $fetch);
    }
    /**
     * Lists the campaigns synced from the project's ad accounts, ordered by name. Filter by `adAccountId`, `status`, `deliveryStatus`, `destination`, or `search` (the name, ignoring case, or the exact id). Fails with `invalid_request` (`ad_account_not_connected`) for a filter naming an account the project has not connected. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "adAccountId"?: string, //Only objects of this connected account, `ad_acct_...`; an account the project has not connected fails with `ad_account_not_connected`.
     *    "status"?: string, //Only objects with this status set on the platform: `on`, `paused` or `removed`.
     *    "deliveryStatus"?: string, //Only objects with this delivery status, such as `delivering` or `rejected`.
     *    "destination"?: string, //Only objects whose ads send people here: `website`, `app_store`, `web_to_app` or `mixed`.
     *    "search"?: string, //Only objects whose name contains this text, ignoring case, or whose id is exactly it. At most 200 characters.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsListCampaignsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsListCampaignsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsListCampaignsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsListCampaignsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsListCampaignsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdsCampaignsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adsListCampaigns(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsListCampaigns($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates a campaign on the platform. With `budget`, its ad groups share a campaign budget; without one, each has its own. Created paused unless `status` is `on`. Sending the same request again with the same `Idempotency-Key` answers the object the first one made; without one, or with anything changed in the body, a repeat makes another. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_account_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAdCampaignBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string, //Names this create, 1 to 64 letters, digits, `_` or `-`. Sending the same request again with the same key answers the object the first one made instead of making another. The key counts together with the body: the same key with anything changed in the body is another create. Send one whenever you may retry.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateCampaignBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateCampaignUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateCampaignForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateCampaignNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateCampaignConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateCampaignInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateCampaignServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdCampaignJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsCreateCampaign(string $projectId, \Voidhash\Generated\Core\Model\CreateAdCampaignBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsCreateCampaign($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Deletes a campaign with its ad groups and ads from the platform, for good. Its numbers stay in the reports. Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $campaignId The platform's id of the campaign.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteCampaignBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteCampaignUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteCampaignForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteCampaignNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteCampaignConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteCampaignInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteCampaignServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function adsDeleteCampaign(string $projectId, string $campaignId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsDeleteCampaign($projectId, $campaignId), $fetch);
    }
    /**
     * Reads one synced campaign by the platform's id. Fails with `not_found` (`campaign_not_found`). Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $campaignId The platform's id of the campaign.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCampaignBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCampaignUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCampaignForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCampaignNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCampaignInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdCampaignJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsGetCampaign(string $projectId, string $campaignId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsGetCampaign($projectId, $campaignId), $fetch);
    }
    /**
     * Changes a campaign's name, status, budget amount, bid strategy or spending limit. A budget is changed where it is set: a campaign whose ad groups hold the budgets refuses one. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $campaignId The platform's id of the campaign.
     * @param \Voidhash\Generated\Core\Model\UpdateAdCampaignBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateCampaignBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateCampaignUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateCampaignForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateCampaignNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateCampaignConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateCampaignInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateCampaignServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdCampaignJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsUpdateCampaign(string $projectId, string $campaignId, \Voidhash\Generated\Core\Model\UpdateAdCampaignBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsUpdateCampaign($projectId, $campaignId, $requestBody), $fetch);
    }
    /**
     * Lists synced ad groups (Meta: ad sets), ordered by name; `campaignId` lists one campaign's. Filter by `adAccountId`, `status`, `deliveryStatus`, `destination`, or `search` (the name, ignoring case, or the exact id). Fails with `invalid_request` (`ad_account_not_connected`) for a filter naming an account the project has not connected. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "adAccountId"?: string, //Only objects of this connected account, `ad_acct_...`; an account the project has not connected fails with `ad_account_not_connected`.
     *    "status"?: string, //Only objects with this status set on the platform: `on`, `paused` or `removed`.
     *    "deliveryStatus"?: string, //Only objects with this delivery status, such as `delivering` or `rejected`.
     *    "destination"?: string, //Only objects whose ads send people here: `website`, `app_store`, `web_to_app` or `mixed`.
     *    "search"?: string, //Only objects whose name contains this text, ignoring case, or whose id is exactly it. At most 200 characters.
     *    "campaignId"?: string, //Only those of this campaign, by the platform's id.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdGroupsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdGroupsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdGroupsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdGroupsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdGroupsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdsAdGroupsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adsListAdGroups(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsListAdGroups($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates an ad group (Meta: ad set) in a campaign: its audience, placements, schedule, bidding and, unless the campaign has one, its budget. An ad group optimizing for conversions counts them on the website with the account's dataset unless `datasetId` or `app` says otherwise. Created paused unless `status` is `on`. Sending the same request again with the same `Idempotency-Key` answers the object the first one made; without one, or with anything changed in the body, a repeat makes another. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAdGroupBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string, //Names this create, 1 to 64 letters, digits, `_` or `-`. Sending the same request again with the same key answers the object the first one made instead of making another. The key counts together with the body: the same key with anything changed in the body is another create. Send one whenever you may retry.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdGroupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdGroupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdGroupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdGroupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdGroupConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdGroupInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdGroupServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdGroupJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsCreateAdGroup(string $projectId, \Voidhash\Generated\Core\Model\CreateAdGroupBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsCreateAdGroup($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Deletes an ad group with its ads from the platform, for good. Its numbers stay in the reports. Fails with `not_found` (`ad_group_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adGroupId The platform's id of the ad group (Meta: ad set).
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdGroupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdGroupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdGroupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdGroupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdGroupConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdGroupInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdGroupServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function adsDeleteAdGroup(string $projectId, string $adGroupId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsDeleteAdGroup($projectId, $adGroupId), $fetch);
    }
    /**
     * Reads one synced ad group by the platform's id. Fails with `not_found` (`ad_group_not_found`). Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adGroupId The platform's id of the ad group (Meta: ad set).
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdGroupJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsGetAdGroup(string $projectId, string $adGroupId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsGetAdGroup($projectId, $adGroupId), $fetch);
    }
    /**
     * Changes an ad group's name, status, budget amount, schedule, bid, or its targeting and placements, which are replaced together. A budget is changed where it is set. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_group_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adGroupId The platform's id of the ad group (Meta: ad set).
     * @param \Voidhash\Generated\Core\Model\UpdateAdGroupBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdGroupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdGroupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdGroupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdGroupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdGroupConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdGroupInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdGroupServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdGroupJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsUpdateAdGroup(string $projectId, string $adGroupId, \Voidhash\Generated\Core\Model\UpdateAdGroupBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsUpdateAdGroup($projectId, $adGroupId, $requestBody), $fetch);
    }
    /**
     * Lists synced ads, ordered by name; `campaignId` or `adGroupId` lists those under one. Filter by `adAccountId`, `status`, `deliveryStatus`, `destination`, or `search` (the name, ignoring case, or the exact id). Fails with `invalid_request` (`ad_account_not_connected`) for a filter naming an account the project has not connected. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "adAccountId"?: string, //Only objects of this connected account, `ad_acct_...`; an account the project has not connected fails with `ad_account_not_connected`.
     *    "status"?: string, //Only objects with this status set on the platform: `on`, `paused` or `removed`.
     *    "deliveryStatus"?: string, //Only objects with this delivery status, such as `delivering` or `rejected`.
     *    "destination"?: string, //Only objects whose ads send people here: `website`, `app_store`, `web_to_app` or `mixed`.
     *    "search"?: string, //Only objects whose name contains this text, ignoring case, or whose id is exactly it. At most 200 characters.
     *    "campaignId"?: string, //Only those of this campaign, by the platform's id.
     *    "adGroupId"?: string, //Only the ads of this ad group, by the platform's id.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsListAdsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdsAdsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adsListAds(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsListAds($projectId, $queryParameters), $fetch);
    }
    /**
     * Creates an ad in an ad group, showing a new creative, a creative of the account or a post of a Page. A new creative's link carries the account's URL parameters unless the request gives its own. Created paused unless `status` is `on`. Sending the same request again with the same `Idempotency-Key` answers the object the first one made; without one, or with anything changed in the body, a repeat makes another. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_group_not_found`) and `not_found` (`creative_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAdBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string, //Names this create, 1 to 64 letters, digits, `_` or `-`. Sending the same request again with the same key answers the object the first one made instead of making another. The key counts together with the body: the same key with anything changed in the body is another create. Send one whenever you may retry.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsCreateAdServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsCreateAd(string $projectId, \Voidhash\Generated\Core\Model\CreateAdBodyJsonEncoding $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsCreateAd($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Deletes an ad from the platform, for good. Its numbers stay in the reports. Fails with `not_found` (`ad_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adId The platform's id of the ad.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function adsDeleteAd(string $projectId, string $adId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsDeleteAd($projectId, $adId), $fetch);
    }
    /**
     * Reads one synced ad by the platform's id, with its landing URL and the tracking parameters it lacks. Fails with `not_found` (`ad_not_found`). Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adId The platform's id of the ad.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsGetAd(string $projectId, string $adId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsGetAd($projectId, $adId), $fetch);
    }
    /**
     * Changes an ad's name or status, or replaces what it shows, which the platform reviews again. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_not_found`). Fails with `not_found` (`creative_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adId The platform's id of the ad.
     * @param \Voidhash\Generated\Core\Model\UpdateAdBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateAdServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsUpdateAd(string $projectId, string $adId, \Voidhash\Generated\Core\Model\UpdateAdBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsUpdateAd($projectId, $adId, $requestBody), $fetch);
    }
    /**
     * Copies a campaign with its live ad groups and ads, all paused. Should copying fail midway, what was copied stays, paused, and the error says so. A repeat makes another copy. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $campaignId The platform's id of the campaign.
     * @param \Voidhash\Generated\Core\Model\DuplicateAdCampaignBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateCampaignBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateCampaignUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateCampaignForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateCampaignNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateCampaignConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateCampaignInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateCampaignServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdCampaignJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsDuplicateCampaign(string $projectId, string $campaignId, \Voidhash\Generated\Core\Model\DuplicateAdCampaignBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsDuplicateCampaign($projectId, $campaignId, $requestBody), $fetch);
    }
    /**
     * Reads a campaign with its ad groups and ads from the platform now, so the reads answer what is set there at this moment rather than at the last sync. Send it before deciding on a change from the current budget or status. Nothing changes on the platform, so it is safe to repeat. Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $campaignId The platform's id of the campaign.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsSyncCampaignBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsSyncCampaignUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsSyncCampaignForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsSyncCampaignNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsSyncCampaignConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsSyncCampaignInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsSyncCampaignServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdCampaignSyncJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsSyncCampaign(string $projectId, string $campaignId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsSyncCampaign($projectId, $campaignId), $fetch);
    }
    /**
     * Archives a campaign with its ad groups and ads. It stops delivering and keeps its numbers, and can afterwards only be deleted. This cannot be undone. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $campaignId The platform's id of the campaign.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveCampaignBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveCampaignUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveCampaignForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveCampaignNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveCampaignConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveCampaignInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveCampaignServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdCampaignJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsArchiveCampaign(string $projectId, string $campaignId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsArchiveCampaign($projectId, $campaignId), $fetch);
    }
    /**
     * Reads, live from the platform, whom an ad group's ads reach and where they show, to change part of it: an update replaces both whole. Fails with `not_found` (`ad_group_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adGroupId The platform's id of the ad group (Meta: ad set).
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupTargetingBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupTargetingUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupTargetingForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupTargetingNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupTargetingConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupTargetingInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetAdGroupTargetingServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdGroupTargetingJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsGetAdGroupTargeting(string $projectId, string $adGroupId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsGetAdGroupTargeting($projectId, $adGroupId), $fetch);
    }
    /**
     * Copies an ad group with its live ads, all paused, into its own campaign or another of the same account. A copy with its own budget fits only a campaign without one. A repeat makes another copy. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_group_not_found`). Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adGroupId The platform's id of the ad group (Meta: ad set).
     * @param \Voidhash\Generated\Core\Model\DuplicateAdGroupBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdGroupJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsDuplicateAdGroup(string $projectId, string $adGroupId, \Voidhash\Generated\Core\Model\DuplicateAdGroupBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsDuplicateAdGroup($projectId, $adGroupId, $requestBody), $fetch);
    }
    /**
     * Archives an ad group with its ads. It stops delivering and keeps its numbers, and can afterwards only be deleted. This cannot be undone. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_group_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adGroupId The platform's id of the ad group (Meta: ad set).
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdGroupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdGroupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdGroupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdGroupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdGroupConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdGroupInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdGroupServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdGroupJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsArchiveAdGroup(string $projectId, string $adGroupId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsArchiveAdGroup($projectId, $adGroupId), $fetch);
    }
    /**
     * Copies an ad, paused, into its own ad group or another of the same account. A repeat makes another copy. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_not_found`). Fails with `not_found` (`ad_group_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adId The platform's id of the ad.
     * @param \Voidhash\Generated\Core\Model\DuplicateAdBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsDuplicateAd(string $projectId, string $adId, \Voidhash\Generated\Core\Model\DuplicateAdBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsDuplicateAd($projectId, $adId, $requestBody), $fetch);
    }
    /**
     * Archives an ad. It stops delivering and keeps its numbers, and can afterwards only be deleted. This cannot be undone. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adId The platform's id of the ad.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsArchiveAd(string $projectId, string $adId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsArchiveAd($projectId, $adId), $fetch);
    }
    /**
     * Shows one image of a synced creative, by the platform's id, as a model can look at it: an image, a video's poster frame, or the platform's small thumbnail when nothing larger was synced, upright, at most 1568 pixels on its longest side, as base64 JPEG. `media` picks which of its images and videos, from 0. It is fetched from the platform's CDN at the link the last sync stored. Fails with `not_found` (`creative_not_found`), `not_found` (`creative_image_not_found`) when no link to the image was synced or it is hosted outside the platform, `invalid_request` (`media_out_of_range` or `image_unreadable`), `invalid_request` (`image_too_large`) for an image over 30 MB, `unavailable` (`creative_image_expired`) when the platform no longer serves the link, which a later sync renews, and `unavailable` (`creative_image_unavailable`). Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $creativeId The platform's id of the creative.
     * @param array{
     *    "media"?: int, //Which of the creative's images and videos, counted from 0 in the order the creatives report lists its `media`. Defaults to 0.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCreativePreviewBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCreativePreviewUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCreativePreviewForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCreativePreviewNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCreativePreviewInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetCreativePreviewServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdCreativePreviewJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsGetCreativePreview(string $projectId, string $creativeId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsGetCreativePreview($projectId, $creativeId, $queryParameters), $fetch);
    }
    /**
     * Reads the project's ads settings: the landing URL prefixes that mark website ads as web-to-app. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsGetSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsGetSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsGetSettings(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsGetSettings($projectId), $fetch);
    }
    /**
     * Replaces the web-to-app landing URL prefixes. Each is a host with an optional path, such as `example.app/start`; a scheme, `www.` and a trailing slash are ignored. Synced ads' destinations change right away. Fails with `invalid_request` (`invalid_landing_prefix`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\UpdateAdSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsUpdateSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsUpdateSettings(string $projectId, \Voidhash\Generated\Core\Model\UpdateAdSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsUpdateSettings($projectId, $requestBody), $fetch);
    }
    /**
     * Reports one Apple Ads or Google Ads account's keywords by campaign, ad group and keyword id, excluding delivery without a keyword, such as Search Match. Removed keywords appear only when they have figures in the range. Spend uses minor units of the account currency and revenue uses US cents. Unavailable figures are null, as measured outcomes always are for Google Ads. Needs `project:ads:read` and, for measured outcomes, `project:analytics:read`. Fails with `invalid_request` (`invalid_report`) for an invalid range or account.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AdsKeywordsReportBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsReportKeywordsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportKeywordsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportKeywordsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportKeywordsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportKeywordsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdsKeywordsReport : \Psr\Http\Message\ResponseInterface)
     */
    public function adsReportKeywords(string $projectId, \Voidhash\Generated\Core\Model\AdsKeywordsReportBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsReportKeywords($projectId, $requestBody), $fetch);
    }
    /**
     * Delivery and outcomes per campaign, ad group or ad over a range: what the platform reports (spend, impressions, clicks, results) next to the people, payers and revenue Voidhash measured from the signups credited to them. Filtered, sorted and paged, with totals over every matching row, account spend no ad accounts for, and an optional breakdown of each row by placement, country, age, gender, device or surface. Ended and removed objects appear only when they delivered in the range. Platform-reported and Voidhash-measured numbers stay in separate objects; measured numbers need `project:analytics:read` and are null without it. Money is in minor units of `currency`, rates are decimals. Safe to repeat. Fails with `invalid_request` (`invalid_report`) for a range or time zone it cannot report on. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AdsPerformanceReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsReportPerformanceBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportPerformanceUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportPerformanceForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportPerformanceNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportPerformanceInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdsPerformanceReportJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsReportPerformance(string $projectId, \Voidhash\Generated\Core\Model\AdsPerformanceReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsReportPerformance($projectId, $requestBody), $fetch);
    }
    /**
     * Compares the spend, platform-reported and measured outcomes of one website or app, says how surely each belongs to it, and names what keeps the two sides from agreeing. Platform-reported, measured and modeled numbers are never added together, and what is not known is null. Money is in minor units of `currency`. Fails with `invalid_request` (`invalid_report` or `invalid_ad_measurement_scope`) and `not_found` (`ad_measurement_scope_not_found`). Needs `project:ads:read` and `project:analytics:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AdsMeasurementReportBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsReportMeasurementBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportMeasurementUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportMeasurementForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportMeasurementNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportMeasurementInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdsMeasurementReport : \Psr\Http\Message\ResponseInterface)
     */
    public function adsReportMeasurement(string $projectId, \Voidhash\Generated\Core\Model\AdsMeasurementReportBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsReportMeasurement($projectId, $requestBody), $fetch);
    }
    /**
     * Creatives by spend over a range, with what they cost and earned across the ads that show them, and signs of fatigue. Paged. Platform-reported and Voidhash-measured numbers stay in separate objects; measured numbers need `project:analytics:read` and are null without it. Money is in minor units of `currency`, rates are decimals. Safe to repeat. Fails with `invalid_request` (`invalid_report`) for a range or time zone it cannot report on. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AdsCreativesReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCreativesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCreativesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCreativesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCreativesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCreativesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdsCreativesReportJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsReportCreatives(string $projectId, \Voidhash\Generated\Core\Model\AdsCreativesReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsReportCreatives($projectId, $requestBody), $fetch);
    }
    /**
     * Payback by acquisition cohort: ROAS, revenue per payer or payers by day since acquisition, per weekly or monthly cohort and per surface, platform, campaign or ad group. Money is in minor units of `currency`. Safe to repeat. Fails with `invalid_request` (`invalid_report`) for a range or time zone it cannot report on. Needs `project:ads:read` and `project:analytics:read`. Fails with `permission_denied` (`permission_denied`) without `project:analytics:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AdsCohortsReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCohortsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCohortsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCohortsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCohortsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportCohortsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdsCohortsReportJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsReportCohorts(string $projectId, \Voidhash\Generated\Core\Model\AdsCohortsReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsReportCohorts($projectId, $requestBody), $fetch);
    }
    /**
     * What changed in the project's ads over a period of up to 7 days, as the hourly syncs and the changes made through Voidhash show it: decisions (objects created, turned on, paused or removed, and budget and bid strategy changes) with their values before and after and who made them when that was through Voidhash and recorded; what each campaign, ad group or ad delivered between syncs, normally per hour; and the platform's revisions of days that had already ended, mostly conversions attributed late. Everything is as the platform reports it, in each ad account's currency (minor units) and time zone. History starts when Voidhash began keeping it (`historySince`). The most recent 2,000 deliveries and revisions are kept, with a `too_many_objects` warning when there were more. Safe to repeat. Fails with `invalid_request` (`invalid_report`) for a period it cannot report on. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\AdsChangesReportBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdsReportChangesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportChangesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportChangesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportChangesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsReportChangesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdsChangesReportJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function adsReportChanges(string $projectId, \Voidhash\Generated\Core\Model\AdsChangesReportBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdsReportChanges($projectId, $requestBody), $fetch);
    }
    /**
     * Reads the project's Meta measurement settings: whether the install referrer key is set, how purchases reach Meta's Conversions API, when Meta last took some and the last error. Secrets are never returned, only whether they are set. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementGetSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementGetSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementGetSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementGetSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementGetSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\MetaMeasurementSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function metaMeasurementGetSettings(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\MetaMeasurementGetSettings($projectId), $fetch);
    }
    /**
     * Changes the fields it names; `null` removes one. Secrets are stored encrypted and never returned. Conversions go only for people whose `$ad_data_sharing` trait is `true`, and turning them on sends only purchases made from then on. Fails with `invalid_request` (`conversions_not_configured`) to turn conversions on without both a dataset and a token, and `invalid_request` (`invalid_install_referrer_key`, `invalid_dataset_id`, `invalid_conversions_token` or `invalid_test_event_code`) for a malformed value, with `param` naming the field. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\UpdateMetaMeasurementSettingsBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementUpdateSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementUpdateSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementUpdateSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementUpdateSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\MetaMeasurementUpdateSettingsInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\MetaMeasurementSettingsJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function metaMeasurementUpdateSettings(string $projectId, \Voidhash\Generated\Core\Model\UpdateMetaMeasurementSettingsBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\MetaMeasurementUpdateSettings($projectId, $requestBody), $fetch);
    }
    /**
     * Lists audiences by id, including pending cleanup. Requires project:ads:manage, project:analytics:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdAudiencesGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function adAudiencesList(string $projectId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAudiencesList($projectId, $queryParameters), $fetch);
    }
    /**
     * Starts a dedicated customer list as a signed-in person. Google requires a separate Data Manager sign-in. Invalid settings return invalid_ad_audience. A duplicate returns ad_audience_exists. Requires project:ads:manage, project:analytics:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateAdAudienceBody $requestBody
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of 1–255 characters for this operation.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdAudience : \Psr\Http\Message\ResponseInterface)
     */
    public function adAudiencesCreate(string $projectId, \Voidhash\Generated\Core\Model\CreateAdAudienceBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAudiencesCreate($projectId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Reads aggregate delivery counts. A missing audience returns ad_audience_not_found. Requires project:ads:manage, project:analytics:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAudienceId The audience id, beginning with adaud_.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdAudience : \Psr\Http\Message\ResponseInterface)
     */
    public function adAudiencesGet(string $projectId, string $adAudienceId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAudiencesGet($projectId, $adAudienceId), $fetch);
    }
    /**
     * Stops uploads and queues removal of the members and owned list. Supply a fresh Google sign-in if cleanup lost access. The audience disappears after confirmation. Requires project:ads:manage, project:analytics:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAudienceId The audience id, beginning with adaud_.
     * @param \Voidhash\Generated\Core\Model\RevokeAdAudienceBody $requestBody
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of 1–255 characters for this operation.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\AdAudience : \Psr\Http\Message\ResponseInterface)
     */
    public function adAudiencesRevoke(string $projectId, string $adAudienceId, \Voidhash\Generated\Core\Model\RevokeAdAudienceBody $requestBody, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\AdAudiencesRevoke($projectId, $adAudienceId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * Lists the latest import of each environment, optionally of one `environment`; a running import is always the latest. Fails with `not_found` (`payment_provider_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "environment"?: string, //Only the import of this environment, `production` or `test`.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPaymentProvidersPaymentProviderIdImportsGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderHistoryImportsList(string $projectId, string $paymentProviderId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderHistoryImportsList($projectId, $paymentProviderId, $queryParameters), $fetch);
    }
    /**
     * Starts importing the history of one environment and answers 202 with the import `running`; follow it with `GET .../imports/{importId}`. Stripe, the App Store, Google Play and payment sources can import. An App Store or Google Play import starts empty: add the purchases to import (App Store transaction ids, Google Play purchase tokens) with `PUT .../imports/{importId}/identifiers`, then conclude it. Fails with `invalid_request` (`history_import_unsupported`) for another provider. Each environment runs one import at a time, and an import reads with the saved Stripe API key, App Store In-App Purchase key, Google Play service account key or payment source endpoint. Fails with `conflict` (`history_import_blocked`) otherwise, with a message saying what to do.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param \Voidhash\Generated\Core\Model\CreatePaymentProviderHistoryImportBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderHistoryImport : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderHistoryImportsCreate(string $projectId, string $paymentProviderId, \Voidhash\Generated\Core\Model\CreatePaymentProviderHistoryImportBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderHistoryImportsCreate($projectId, $paymentProviderId, $requestBody), $fetch);
    }
    /**
     * Reads an import, to follow its progress. Only the latest import of each environment can be read. Fails with `not_found` (`history_import_not_found`) for an earlier one or an import of another provider.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $importId The import's id, `pp_import_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsGetBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsGetUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsGetForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsGetNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsGetInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderHistoryImport : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderHistoryImportsGet(string $projectId, string $paymentProviderId, string $importId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderHistoryImportsGet($projectId, $paymentProviderId, $importId), $fetch);
    }
    /**
     * Cancels a running import. Items being applied finish and are counted; no further step starts. Canceling an import that already ended returns it unchanged. Only the latest import of an environment can be addressed. Fails with `not_found` (`history_import_not_found`) for the others.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $importId The import's id, `pp_import_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCancelBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCancelUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCancelForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCancelNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsCancelInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderHistoryImport : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderHistoryImportsCancel(string $projectId, string $paymentProviderId, string $importId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderHistoryImportsCancel($projectId, $paymentProviderId, $importId), $fetch);
    }
    /**
     * The import's report: every purchase added to it and what became of it, of one `outcome` if asked. Kept for 30 days after the import ends. Only the latest import of an environment can be read. Fails with `not_found` (`history_import_not_found`) for the others.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $importId The import's id, `pp_import_...`.
     * @param array{
     *    "cursor"?: string, //Where the page starts: the `pageInfo.endCursor` of the previous page. Omit it for the first page.
     *    "limit"?: int, //How many items to return, from 1 to 100. Defaults to 50.
     *    "outcome"?: string, //Only the purchases with this outcome; all of them when left out.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListIdentifiersBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListIdentifiersUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListIdentifiersForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListIdentifiersNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsListIdentifiersInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdPaymentProvidersPaymentProviderIdImportsImportIdIdentifiersGetResponse200 : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderHistoryImportsListIdentifiers(string $projectId, string $paymentProviderId, string $importId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderHistoryImportsListIdentifiers($projectId, $paymentProviderId, $importId, $queryParameters), $fetch);
    }
    /**
     * Adds up to 1,000 purchases to an import that is still `collecting`: to an App Store import by one of their transaction ids (`transactionId`), to a Google Play import by their purchase token (`purchaseToken`), each with your id for its buyer if you have it. The import looks them up as they arrive, at a pace that leaves most of the store's API quota to your app's live traffic. Adding the same purchase again changes nothing. Fails with `invalid_request` (`history_import_identifier_mismatch`) for an identifier of the other store, with `conflict` (`history_import_closed`) once the import was concluded or ended, with `conflict` (`history_import_identifier_limit`) past 100,000 per import, and with `invalid_request` (`history_import_unsupported`) for an import of another provider.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $importId The import's id, `pp_import_...`.
     * @param \Voidhash\Generated\Core\Model\AddStoreImportIdentifiersBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsAddIdentifiersBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsAddIdentifiersUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsAddIdentifiersForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsAddIdentifiersNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsAddIdentifiersConflictException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsAddIdentifiersInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderHistoryImport : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderHistoryImportsAddIdentifiers(string $projectId, string $paymentProviderId, string $importId, \Voidhash\Generated\Core\Model\AddStoreImportIdentifiersBody $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderHistoryImportsAddIdentifiers($projectId, $paymentProviderId, $importId, $requestBody), $fetch);
    }
    /**
     * Says you added every purchase: the App Store or Google Play import completes once it looked them all up. Concluding an import that no longer takes identifiers returns it unchanged. Only the latest import of an environment can be addressed. Fails with `not_found` (`history_import_not_found`) for the others.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $paymentProviderId The id of the project's payment provider connection, `pp_conf_...`.
     * @param string $importId The import's id, `pp_import_...`.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsConcludeBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsConcludeUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsConcludeForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsConcludeNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PaymentProviderHistoryImportsConcludeInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\PaymentProviderHistoryImport : \Psr\Http\Message\ResponseInterface)
     */
    public function paymentProviderHistoryImportsConclude(string $projectId, string $paymentProviderId, string $importId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\PaymentProviderHistoryImportsConclude($projectId, $paymentProviderId, $importId), $fetch);
    }
    /**
     * Sends feedback to the Voidhash team as the signed-in person. Only a person can send it. An `organizationId` or `projectId` the person cannot use is left out rather than recorded.
     * @param \Voidhash\Generated\Core\Model\CreateFeedbackBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\FeedbackCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeedbackCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeedbackCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeedbackCreateInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\FeedbackJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function feedbackCreate(\Voidhash\Generated\Core\Model\CreateFeedbackBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\FeedbackCreate($requestBody), $fetch);
    }
    /**
     * Runs one read-only VoidQL `SELECT` over the project and returns up to `limit` rows (100 by default, at most 10,000) with `isTruncated` when there were more. `getSchema` lists the tables and their columns. Running a query changes nothing, so it is safe to repeat. Personal data (people's email, name and traits, and event keys that identify a person, such as `properties.$email` or `context.$ip`) needs the `project:persons:read` permission as well. A query runs for at most 20 seconds. Fails with `invalid_request` (`voidql_syntax`, `voidql_unsupported`, `voidql_unknown_relation`, `voidql_unknown_field`, `voidql_too_complex` or `voidql_rejected`) with a message saying what to change, where `param` names the field of an unknown one and a rejection names the database's error code; `permission_denied` (`personal_data`) for personal data without the permission; `rate_limited` (`voidql_quota`) when the organization runs too many queries; and `unavailable` (`voidql_timeout`, `voidql_memory` or `voidql_unavailable`) when the query could not finish.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\VoidQlQueryBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\VoidqlQueryBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlQueryUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlQueryForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlQueryNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlQueryTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlQueryInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlQueryServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\VoidQlQueryResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function voidqlQuery(string $projectId, \Voidhash\Generated\Core\Model\VoidQlQueryBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\VoidqlQuery($projectId, $requestBody), $fetch);
    }
    /**
     * Checks a VoidQL `SELECT` and explains it without running it: the columns it would return and whether each can be NULL, the tables it reads (`relations`), the projects it covers, whether it reads personal data, and the database's index-based estimate of the rows it would scan (`null` when it cannot estimate). The database checks the query without reading data, so it fails like `query` for a query that does not compile or that the database would refuse (`voidql_rejected`). Use it to check a query, or its cost, before `query`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\VoidQlExplainBodyJsonEncoding $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\VoidqlExplainBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlExplainUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlExplainForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlExplainNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlExplainTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlExplainInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlExplainServiceUnavailableException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\VoidQlExplainResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function voidqlExplain(string $projectId, \Voidhash\Generated\Core\Model\VoidQlExplainBodyJsonEncoding $requestBody, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\VoidqlExplain($projectId, $requestBody), $fetch);
    }
    /**
     * The tables (`relations`) a VoidQL query can read, each with its columns (type, description, whether it is personal data, and the column it refers to, such as `subscriptions.person_id` → `people.id`), its JSON namespaces, and the functions a query may call. Money columns are integer minor units: `*_amount` in the row's `currency`, `*_usd` in US cents.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Voidhash\Generated\Core\Exception\VoidqlGetSchemaBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlGetSchemaUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlGetSchemaForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlGetSchemaNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\VoidqlGetSchemaInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Voidhash\Generated\Core\Model\VoidQlSchemaResultJsonEncoding : \Psr\Http\Message\ResponseInterface)
     */
    public function voidqlGetSchema(string $projectId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Voidhash\Generated\Core\Endpoint\VoidqlGetSchema($projectId), $fetch);
    }
    public static function create($httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [])
    {
        if (null === $httpClient) {
            $httpClient = \Http\Discovery\Psr18ClientDiscovery::find();
            $plugins = [];
            if (count($additionalPlugins) > 0) {
                $plugins = array_merge($plugins, $additionalPlugins);
            }
            $httpClient = new \Http\Client\Common\PluginClient($httpClient, $plugins);
        }
        $requestFactory = \Http\Discovery\Psr17FactoryDiscovery::findRequestFactory();
        $streamFactory = \Http\Discovery\Psr17FactoryDiscovery::findStreamFactory();
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Voidhash\Generated\Core\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true]))]);
        return new static($httpClient, $requestFactory, $serializer, $streamFactory);
    }
}