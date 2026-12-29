import type { VoidhashCoreClient } from "@voidhash/generated-clients";
import * as Effect from "effect/Effect";

/**
 * Groups the core client's operations by API group. Project-scoped operations
 * take their project id from `projectId`, which the SDK resolves once per
 * client, so callers never pass it.
 */
export const groupCoreClient = <ProjectIdError>(
  client: VoidhashCoreClient,
  projectId: Effect.Effect<string, ProjectIdError>,
) => ({
  activity: {
    list: (request: {
      params: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly subjectType: string;
        readonly subjectId: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.activityList(resolvedProjectId, {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          subjectType: request.params["subjectType"],
          subjectId: request.params["subjectId"],
        }),
      ),
  },
  adAccounts: {
    activateManagement: (request: {
      params: { readonly adAccountId: string };
      payload: Parameters<VoidhashCoreClient["adAccountsActivateManagement"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsActivateManagement(
          resolvedProjectId,
          request.params["adAccountId"],
          request.payload,
        ),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["adAccountsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsCreate(resolvedProjectId, request.payload),
      ),
    createImage: (request: {
      params: { readonly adAccountId: string };
      payload: Parameters<VoidhashCoreClient["adAccountsCreateImage"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsCreateImage(
          resolvedProjectId,
          request.params["adAccountId"],
          request.payload,
        ),
      ),
    deactivateManagement: (request: { params: { readonly adAccountId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsDeactivateManagement(resolvedProjectId, request.params["adAccountId"]),
      ),
    delete: (request: { params: { readonly adAccountId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsDelete(resolvedProjectId, request.params["adAccountId"]),
      ),
    get: (request: { params: { readonly adAccountId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsGet(resolvedProjectId, request.params["adAccountId"]),
      ),
    getManagementOptions: (request: { params: { readonly adAccountId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsGetManagementOptions(resolvedProjectId, request.params["adAccountId"]),
      ),
    getManagementSettings: (request: { params: { readonly adAccountId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsGetManagementSettings(resolvedProjectId, request.params["adAccountId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    queryAvailable: (request: {
      payload: Parameters<VoidhashCoreClient["adAccountsQueryAvailable"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsQueryAvailable(resolvedProjectId, request.payload),
      ),
    updateManagementSettings: (request: {
      params: { readonly adAccountId: string };
      payload: Parameters<VoidhashCoreClient["adAccountsUpdateManagementSettings"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAccountsUpdateManagementSettings(
          resolvedProjectId,
          request.params["adAccountId"],
          request.payload,
        ),
      ),
  },
  adAudiences: {
    create: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["adAudiencesCreate"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAudiencesCreate(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    get: (request: { params: { readonly adAudienceId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAudiencesGet(resolvedProjectId, request.params["adAudienceId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAudiencesList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    revoke: (request: {
      params: { readonly adAudienceId: string; readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["adAudiencesRevoke"]>[2]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adAudiencesRevoke(resolvedProjectId, request.params["adAudienceId"], {
          params: { "idempotency-key": request.params["idempotency-key"] },
          payload: request.payload,
        }),
      ),
  },
  adConversionDestinations: {
    delete: (request: { params: { readonly destinationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionDestinationsDelete(resolvedProjectId, request.params["destinationId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionDestinationsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    test: (request: {
      params: { readonly destinationId: string; readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["adConversionDestinationsTest"]>[2]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionDestinationsTest(resolvedProjectId, request.params["destinationId"], {
          params: { "idempotency-key": request.params["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    upsert: (request: {
      params: { readonly destinationKey: string };
      payload: Parameters<VoidhashCoreClient["adConversionDestinationsUpsert"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionDestinationsUpsert(
          resolvedProjectId,
          request.params["destinationKey"],
          request.payload,
        ),
      ),
  },
  adConversionMappings: {
    create: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["adConversionMappingsCreate"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionMappingsCreate(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    delete: (request: { params: { readonly mappingId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionMappingsDelete(resolvedProjectId, request.params["mappingId"]),
      ),
    get: (request: { params: { readonly mappingId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionMappingsGet(resolvedProjectId, request.params["mappingId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionMappingsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    update: (request: {
      params: { readonly mappingId: string };
      payload: Parameters<VoidhashCoreClient["adConversionMappingsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adConversionMappingsUpdate(
          resolvedProjectId,
          request.params["mappingId"],
          request.payload,
        ),
      ),
  },
  adMeasurementScopes: {
    create: (request: {
      payload: Parameters<VoidhashCoreClient["adMeasurementScopesCreate"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adMeasurementScopesCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly scopeId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adMeasurementScopesDelete(resolvedProjectId, request.params["scopeId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adMeasurementScopesList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    update: (request: {
      params: { readonly scopeId: string };
      payload: Parameters<VoidhashCoreClient["adMeasurementScopesUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adMeasurementScopesUpdate(
          resolvedProjectId,
          request.params["scopeId"],
          request.payload,
        ),
      ),
  },
  ads: {
    archiveAd: (request: { params: { readonly adId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsArchiveAd(resolvedProjectId, request.params["adId"]),
      ),
    archiveAdGroup: (request: { params: { readonly adGroupId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsArchiveAdGroup(resolvedProjectId, request.params["adGroupId"]),
      ),
    archiveCampaign: (request: { params: { readonly campaignId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsArchiveCampaign(resolvedProjectId, request.params["campaignId"]),
      ),
    createAd: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["adsCreateAd"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsCreateAd(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    createAdGroup: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["adsCreateAdGroup"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsCreateAdGroup(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    createCampaign: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["adsCreateCampaign"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsCreateCampaign(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    deleteAd: (request: { params: { readonly adId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsDeleteAd(resolvedProjectId, request.params["adId"]),
      ),
    deleteAdGroup: (request: { params: { readonly adGroupId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsDeleteAdGroup(resolvedProjectId, request.params["adGroupId"]),
      ),
    deleteCampaign: (request: { params: { readonly campaignId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsDeleteCampaign(resolvedProjectId, request.params["campaignId"]),
      ),
    duplicateAd: (request: {
      params: { readonly adId: string };
      payload: Parameters<VoidhashCoreClient["adsDuplicateAd"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsDuplicateAd(resolvedProjectId, request.params["adId"], request.payload),
      ),
    duplicateAdGroup: (request: {
      params: { readonly adGroupId: string };
      payload: Parameters<VoidhashCoreClient["adsDuplicateAdGroup"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsDuplicateAdGroup(resolvedProjectId, request.params["adGroupId"], request.payload),
      ),
    duplicateCampaign: (request: {
      params: { readonly campaignId: string };
      payload: Parameters<VoidhashCoreClient["adsDuplicateCampaign"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsDuplicateCampaign(
          resolvedProjectId,
          request.params["campaignId"],
          request.payload,
        ),
      ),
    getAd: (request: { params: { readonly adId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsGetAd(resolvedProjectId, request.params["adId"]),
      ),
    getAdGroup: (request: { params: { readonly adGroupId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsGetAdGroup(resolvedProjectId, request.params["adGroupId"]),
      ),
    getAdGroupTargeting: (request: { params: { readonly adGroupId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsGetAdGroupTargeting(resolvedProjectId, request.params["adGroupId"]),
      ),
    getCampaign: (request: { params: { readonly campaignId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsGetCampaign(resolvedProjectId, request.params["campaignId"]),
      ),
    getCreativePreview: (request: {
      params: { readonly creativeId: string; readonly media?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsGetCreativePreview(resolvedProjectId, request.params["creativeId"], {
          media: request.params["media"],
        }),
      ),
    getSettings: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.adsGetSettings(resolvedProjectId)),
    listAdGroups: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly adAccountId?: string;
        readonly status?: "on" | "paused" | "removed";
        readonly deliveryStatus?:
          | "delivering"
          | "learning"
          | "learning_limited"
          | "not_delivering"
          | "in_review"
          | "rejected"
          | "paused"
          | "off_by_parent"
          | "scheduled"
          | "ended"
          | "account_issue"
          | "unknown";
        readonly destination?: "website" | "app_store" | "web_to_app" | "mixed";
        readonly search?: string;
        readonly campaignId?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsListAdGroups(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          adAccountId: request?.params?.["adAccountId"],
          status: request?.params?.["status"],
          deliveryStatus: request?.params?.["deliveryStatus"],
          destination: request?.params?.["destination"],
          search: request?.params?.["search"],
          campaignId: request?.params?.["campaignId"],
        }),
      ),
    listAds: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly adAccountId?: string;
        readonly status?: "on" | "paused" | "removed";
        readonly deliveryStatus?:
          | "delivering"
          | "learning"
          | "learning_limited"
          | "not_delivering"
          | "in_review"
          | "rejected"
          | "paused"
          | "off_by_parent"
          | "scheduled"
          | "ended"
          | "account_issue"
          | "unknown";
        readonly destination?: "website" | "app_store" | "web_to_app" | "mixed";
        readonly search?: string;
        readonly campaignId?: string;
        readonly adGroupId?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsListAds(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          adAccountId: request?.params?.["adAccountId"],
          status: request?.params?.["status"],
          deliveryStatus: request?.params?.["deliveryStatus"],
          destination: request?.params?.["destination"],
          search: request?.params?.["search"],
          campaignId: request?.params?.["campaignId"],
          adGroupId: request?.params?.["adGroupId"],
        }),
      ),
    listCampaigns: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly adAccountId?: string;
        readonly status?: "on" | "paused" | "removed";
        readonly deliveryStatus?:
          | "delivering"
          | "learning"
          | "learning_limited"
          | "not_delivering"
          | "in_review"
          | "rejected"
          | "paused"
          | "off_by_parent"
          | "scheduled"
          | "ended"
          | "account_issue"
          | "unknown";
        readonly destination?: "website" | "app_store" | "web_to_app" | "mixed";
        readonly search?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsListCampaigns(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          adAccountId: request?.params?.["adAccountId"],
          status: request?.params?.["status"],
          deliveryStatus: request?.params?.["deliveryStatus"],
          destination: request?.params?.["destination"],
          search: request?.params?.["search"],
        }),
      ),
    reportChanges: (request: { payload: Parameters<VoidhashCoreClient["adsReportChanges"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsReportChanges(resolvedProjectId, request.payload),
      ),
    reportCohorts: (request: { payload: Parameters<VoidhashCoreClient["adsReportCohorts"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsReportCohorts(resolvedProjectId, request.payload),
      ),
    reportCreatives: (request: {
      payload: Parameters<VoidhashCoreClient["adsReportCreatives"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsReportCreatives(resolvedProjectId, request.payload),
      ),
    reportKeywords: (request: {
      payload: Parameters<VoidhashCoreClient["adsReportKeywords"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsReportKeywords(resolvedProjectId, request.payload),
      ),
    reportMeasurement: (request: {
      payload: Parameters<VoidhashCoreClient["adsReportMeasurement"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsReportMeasurement(resolvedProjectId, request.payload),
      ),
    reportPerformance: (request: {
      payload: Parameters<VoidhashCoreClient["adsReportPerformance"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsReportPerformance(resolvedProjectId, request.payload),
      ),
    syncCampaign: (request: { params: { readonly campaignId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsSyncCampaign(resolvedProjectId, request.params["campaignId"]),
      ),
    updateAd: (request: {
      params: { readonly adId: string };
      payload: Parameters<VoidhashCoreClient["adsUpdateAd"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsUpdateAd(resolvedProjectId, request.params["adId"], request.payload),
      ),
    updateAdGroup: (request: {
      params: { readonly adGroupId: string };
      payload: Parameters<VoidhashCoreClient["adsUpdateAdGroup"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsUpdateAdGroup(resolvedProjectId, request.params["adGroupId"], request.payload),
      ),
    updateCampaign: (request: {
      params: { readonly campaignId: string };
      payload: Parameters<VoidhashCoreClient["adsUpdateCampaign"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsUpdateCampaign(resolvedProjectId, request.params["campaignId"], request.payload),
      ),
    updateSettings: (request: {
      payload: Parameters<VoidhashCoreClient["adsUpdateSettings"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.adsUpdateSettings(resolvedProjectId, request.payload),
      ),
  },
  agentProjectFiles: {
    archive: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesArchive(resolvedProjectId, request.params["fileId"]),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["agentProjectFilesCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesDelete(resolvedProjectId, request.params["fileId"]),
      ),
    get: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesGet(resolvedProjectId, request.params["fileId"]),
      ),
    getContent: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesGetContent(resolvedProjectId, request.params["fileId"]),
      ),
    list: (request: {
      params: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly agentProjectId: string;
        readonly space?: "project" | "user";
        readonly parentId?: string;
        readonly isArchived?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesList(resolvedProjectId, {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          agentProjectId: request.params["agentProjectId"],
          space: request.params["space"],
          parentId: request.params["parentId"],
          isArchived: request.params["isArchived"],
        }),
      ),
    setContent: (request: {
      params: { readonly fileId: string };
      payload: Parameters<VoidhashCoreClient["agentProjectFilesSetContent"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesSetContent(
          resolvedProjectId,
          request.params["fileId"],
          request.payload,
        ),
      ),
    unarchive: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesUnarchive(resolvedProjectId, request.params["fileId"]),
      ),
    update: (request: {
      params: { readonly fileId: string };
      payload: Parameters<VoidhashCoreClient["agentProjectFilesUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectFilesUpdate(
          resolvedProjectId,
          request.params["fileId"],
          request.payload,
        ),
      ),
  },
  agentProjects: {
    get: (request: { params: { readonly agentProjectId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectsGet(resolvedProjectId, request.params["agentProjectId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly key?: string;
        readonly isArchived?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.agentProjectsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          key: request?.params?.["key"],
          isArchived: request?.params?.["isArchived"],
        }),
      ),
  },
  analytics: {
    reportAcquisition: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsReportAcquisition"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportAcquisition(resolvedProjectId, request.payload),
      ),
    reportAcquisitionCohorts: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsReportAcquisitionCohorts"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportAcquisitionCohorts(resolvedProjectId, request.payload),
      ),
    reportCharts: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsReportCharts"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportCharts(resolvedProjectId, request.payload),
      ),
    reportInsights: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsReportInsights"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportInsights(resolvedProjectId, request.payload),
      ),
    reportLiveUsers: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportLiveUsers(resolvedProjectId),
      ),
    reportMetricActors: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsReportMetricActors"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportMetricActors(resolvedProjectId, request.payload),
      ),
    reportMetrics: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsReportMetrics"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportMetrics(resolvedProjectId, request.payload),
      ),
    reportReengagement: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsReportReengagement"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportReengagement(resolvedProjectId, request.payload),
      ),
    reportTrackingHealth: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsReportTrackingHealth(resolvedProjectId),
      ),
  },
  analyticsAlerts: {
    create: (request: { payload: Parameters<VoidhashCoreClient["analyticsAlertsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAlertsCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly alertId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAlertsDelete(resolvedProjectId, request.params["alertId"]),
      ),
    get: (request: { params: { readonly alertId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAlertsGet(resolvedProjectId, request.params["alertId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAlertsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    update: (request: {
      params: { readonly alertId: string };
      payload: Parameters<VoidhashCoreClient["analyticsAlertsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAlertsUpdate(resolvedProjectId, request.params["alertId"], request.payload),
      ),
  },
  analyticsAnnotations: {
    create: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsAnnotationsCreate"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAnnotationsCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly annotationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAnnotationsDelete(resolvedProjectId, request.params["annotationId"]),
      ),
    get: (request: { params: { readonly annotationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAnnotationsGet(resolvedProjectId, request.params["annotationId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly from?: string;
        readonly to?: string;
        readonly search?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAnnotationsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          from: request?.params?.["from"],
          to: request?.params?.["to"],
          search: request?.params?.["search"],
        }),
      ),
    update: (request: {
      params: { readonly annotationId: string };
      payload: Parameters<VoidhashCoreClient["analyticsAnnotationsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsAnnotationsUpdate(
          resolvedProjectId,
          request.params["annotationId"],
          request.payload,
        ),
      ),
  },
  analyticsCohorts: {
    addPeople: (request: {
      params: { readonly cohortId: string };
      payload: Parameters<VoidhashCoreClient["analyticsCohortsAddPeople"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsAddPeople(
          resolvedProjectId,
          request.params["cohortId"],
          request.payload,
        ),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["analyticsCohortsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly cohortId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsDelete(resolvedProjectId, request.params["cohortId"]),
      ),
    evaluate: (request: {
      payload: Parameters<VoidhashCoreClient["analyticsCohortsEvaluate"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsEvaluate(resolvedProjectId, request.payload),
      ),
    get: (request: { params: { readonly cohortId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsGet(resolvedProjectId, request.params["cohortId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    listPeople: (request: {
      params: {
        readonly cohortId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly search?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsListPeople(resolvedProjectId, request.params["cohortId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          search: request.params["search"],
        }),
      ),
    removePerson: (request: { params: { readonly cohortId: string; readonly personId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsRemovePerson(
          resolvedProjectId,
          request.params["cohortId"],
          request.params["personId"],
        ),
      ),
    update: (request: {
      params: { readonly cohortId: string };
      payload: Parameters<VoidhashCoreClient["analyticsCohortsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsCohortsUpdate(
          resolvedProjectId,
          request.params["cohortId"],
          request.payload,
        ),
      ),
  },
  analyticsGroups: {
    delete: (request: { params: { readonly groupId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsGroupsDelete(resolvedProjectId, request.params["groupId"]),
      ),
    get: (request: { params: { readonly groupId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsGroupsGet(resolvedProjectId, request.params["groupId"]),
      ),
    list: (request: {
      params: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly groupType: string;
        readonly key?: string;
        readonly search?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsGroupsList(resolvedProjectId, {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          groupType: request.params["groupType"],
          key: request.params["key"],
          search: request.params["search"],
        }),
      ),
    listPeople: (request: {
      params: {
        readonly groupId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly days?: number;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsGroupsListPeople(resolvedProjectId, request.params["groupId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          days: request.params["days"],
        }),
      ),
    update: (request: {
      params: { readonly groupId: string };
      payload: Parameters<VoidhashCoreClient["analyticsGroupsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsGroupsUpdate(resolvedProjectId, request.params["groupId"], request.payload),
      ),
  },
  analyticsGroupTypes: {
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsGroupTypesList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    update: (request: {
      params: { readonly groupTypeId: string };
      payload: Parameters<VoidhashCoreClient["analyticsGroupTypesUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.analyticsGroupTypesUpdate(
          resolvedProjectId,
          request.params["groupTypeId"],
          request.payload,
        ),
      ),
  },
  apiKeys: {
    create: (request: { payload: Parameters<VoidhashCoreClient["apiKeysCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.apiKeysCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly apiKeyId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.apiKeysDelete(resolvedProjectId, request.params["apiKeyId"]),
      ),
    get: (request: { params: { readonly apiKeyId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.apiKeysGet(resolvedProjectId, request.params["apiKeyId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly type?: "publishable" | "secret";
        readonly environment?: "production" | "test";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.apiKeysList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          type: request?.params?.["type"],
          environment: request?.params?.["environment"],
        }),
      ),
    rotate: (request: {
      params: { readonly apiKeyId: string };
      payload: Parameters<VoidhashCoreClient["apiKeysRotate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.apiKeysRotate(resolvedProjectId, request.params["apiKeyId"], request.payload),
      ),
    update: (request: {
      params: { readonly apiKeyId: string };
      payload: Parameters<VoidhashCoreClient["apiKeysUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.apiKeysUpdate(resolvedProjectId, request.params["apiKeyId"], request.payload),
      ),
  },
  applePostbacks: {
    reportPostbacks: (request: {
      payload: Parameters<VoidhashCoreClient["applePostbacksReportPostbacks"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.applePostbacksReportPostbacks(resolvedProjectId, request.payload),
      ),
  },
  assets: {
    create: (request: { payload: Parameters<VoidhashCoreClient["assetsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.assetsCreate(resolvedProjectId, request.payload),
      ),
    createUpload: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["assetsCreateUpload"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.assetsCreateUpload(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    get: (request: { params: { readonly assetId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.assetsGet(resolvedProjectId, request.params["assetId"]),
      ),
    getPreview: (request: { params: { readonly assetId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.assetsGetPreview(resolvedProjectId, request.params["assetId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly kind?: "image" | "video" | "font" | "document";
        readonly search?: string;
        readonly url?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.assetsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          kind: request?.params?.["kind"],
          search: request?.params?.["search"],
          url: request?.params?.["url"],
        }),
      ),
  },
  attribution: {
    getInstall: (request: { params: { readonly appInstallId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionGetInstall(resolvedProjectId, request.params["appInstallId"]),
      ),
    getInstallDebug: (request: { params: { readonly appInstallId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionGetInstallDebug(resolvedProjectId, request.params["appInstallId"]),
      ),
    getSettings: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionGetSettings(resolvedProjectId),
      ),
    listInstalls: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly hasUninstallEstimate?: "true" | "false";
        readonly personId?: string;
        readonly installId?: string;
        readonly platform?: "ios" | "android";
        readonly environment?: "production" | "test";
        readonly status?: "attributed" | "organic" | "unavailable";
        readonly adNetwork?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionListInstalls(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          hasUninstallEstimate: request?.params?.["hasUninstallEstimate"],
          personId: request?.params?.["personId"],
          installId: request?.params?.["installId"],
          platform: request?.params?.["platform"],
          environment: request?.params?.["environment"],
          status: request?.params?.["status"],
          adNetwork: request?.params?.["adNetwork"],
        }),
      ),
    updateSettings: (request: {
      payload: Parameters<VoidhashCoreClient["attributionUpdateSettings"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionUpdateSettings(resolvedProjectId, request.payload),
      ),
  },
  attributionLinks: {
    archive: (request: {
      params: { readonly attributionLinkId: string; readonly "idempotency-key"?: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionLinksArchive(resolvedProjectId, request.params["attributionLinkId"], {
          "idempotency-key": request.params["idempotency-key"],
        }),
      ),
    create: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["attributionLinksCreate"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionLinksCreate(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    get: (request: { params: { readonly attributionLinkId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionLinksGet(resolvedProjectId, request.params["attributionLinkId"]),
      ),
    getQrCode: (request: { params: { readonly attributionLinkId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionLinksGetQrCode(resolvedProjectId, request.params["attributionLinkId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly isCreatedInApp?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionLinksList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          isCreatedInApp: request?.params?.["isCreatedInApp"],
        }),
      ),
    unarchive: (request: {
      params: { readonly attributionLinkId: string; readonly "idempotency-key"?: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionLinksUnarchive(resolvedProjectId, request.params["attributionLinkId"], {
          "idempotency-key": request.params["idempotency-key"],
        }),
      ),
    update: (request: {
      params: { readonly attributionLinkId: string };
      payload: Parameters<VoidhashCoreClient["attributionLinksUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.attributionLinksUpdate(
          resolvedProjectId,
          request.params["attributionLinkId"],
          request.payload,
        ),
      ),
  },
  auditLog: {
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly entityType?: string;
        readonly entityId?: string;
        readonly parentEntityId?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.auditLogList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          entityType: request?.params?.["entityType"],
          entityId: request?.params?.["entityId"],
          parentEntityId: request?.params?.["parentEntityId"],
        }),
      ),
  },
  automations: {
    activate: (request: { params: { readonly automationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsActivate(resolvedProjectId, request.params["automationId"]),
      ),
    archive: (request: { params: { readonly automationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsArchive(resolvedProjectId, request.params["automationId"]),
      ),
    cancelRun: (request: { params: { readonly runId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsCancelRun(resolvedProjectId, request.params["runId"]),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["automationsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsCreate(resolvedProjectId, request.payload),
      ),
    createRun: (request: {
      params: { readonly automationId: string };
      payload: Parameters<VoidhashCoreClient["automationsCreateRun"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsCreateRun(
          resolvedProjectId,
          request.params["automationId"],
          request.payload,
        ),
      ),
    explain: (request: { params: { readonly automationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsExplain(resolvedProjectId, request.params["automationId"]),
      ),
    get: (request: { params: { readonly automationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsGet(resolvedProjectId, request.params["automationId"]),
      ),
    getCatalog: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsGetCatalog(resolvedProjectId),
      ),
    getRun: (request: { params: { readonly runId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsGetRun(resolvedProjectId, request.params["runId"]),
      ),
    getStats: (request: { params: { readonly automationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsGetStats(resolvedProjectId, request.params["automationId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly isArchived?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          isArchived: request?.params?.["isArchived"],
        }),
      ),
    listCohorts: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsListCohorts(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    listRuns: (request: {
      params: {
        readonly automationId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly personId?: string;
        readonly status?:
          | "queued"
          | "running"
          | "waiting"
          | "paused"
          | "completed"
          | "failed"
          | "cancelled"
          | "exited";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsListRuns(resolvedProjectId, request.params["automationId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          personId: request.params["personId"],
          status: request.params["status"],
        }),
      ),
    listVersions: (request: {
      params: { readonly automationId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsListVersions(resolvedProjectId, request.params["automationId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    pause: (request: { params: { readonly automationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsPause(resolvedProjectId, request.params["automationId"]),
      ),
    retryRun: (request: { params: { readonly runId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsRetryRun(resolvedProjectId, request.params["runId"]),
      ),
    test: (request: {
      params: { readonly automationId: string };
      payload: Parameters<VoidhashCoreClient["automationsTest"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsTest(resolvedProjectId, request.params["automationId"], request.payload),
      ),
    unarchive: (request: { params: { readonly automationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsUnarchive(resolvedProjectId, request.params["automationId"]),
      ),
    update: (request: {
      params: { readonly automationId: string };
      payload: Parameters<VoidhashCoreClient["automationsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.automationsUpdate(
          resolvedProjectId,
          request.params["automationId"],
          request.payload,
        ),
      ),
  },
  boards: {
    archiveTask: (request: { params: { readonly boardId: string; readonly taskId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsArchiveTask(
          resolvedProjectId,
          request.params["boardId"],
          request.params["taskId"],
        ),
      ),
    createColumn: (request: {
      params: { readonly boardId: string };
      payload: Parameters<VoidhashCoreClient["boardsCreateColumn"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsCreateColumn(resolvedProjectId, request.params["boardId"], request.payload),
      ),
    createLabel: (request: {
      params: { readonly boardId: string };
      payload: Parameters<VoidhashCoreClient["boardsCreateLabel"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsCreateLabel(resolvedProjectId, request.params["boardId"], request.payload),
      ),
    createTask: (request: {
      params: { readonly boardId: string; readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["boardsCreateTask"]>[2]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsCreateTask(resolvedProjectId, request.params["boardId"], {
          params: { "idempotency-key": request.params["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    deleteColumn: (request: {
      params: { readonly boardId: string; readonly columnId: string; readonly moveTasksTo: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsDeleteColumn(
          resolvedProjectId,
          request.params["boardId"],
          request.params["columnId"],
          { moveTasksTo: request.params["moveTasksTo"] },
        ),
      ),
    deleteLabel: (request: { params: { readonly boardId: string; readonly labelId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsDeleteLabel(
          resolvedProjectId,
          request.params["boardId"],
          request.params["labelId"],
        ),
      ),
    get: (request: { params: { readonly boardId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsGet(resolvedProjectId, request.params["boardId"]),
      ),
    getTask: (request: { params: { readonly boardId: string; readonly taskId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsGetTask(
          resolvedProjectId,
          request.params["boardId"],
          request.params["taskId"],
        ),
      ),
    listTasks: (request: {
      params: {
        readonly boardId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly columnId?: string;
        readonly assignee?: string;
        readonly labelId?: string;
        readonly priority?: "none" | "low" | "medium" | "high" | "urgent";
        readonly isArchived?: "true" | "false";
        readonly text?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsListTasks(resolvedProjectId, request.params["boardId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          columnId: request.params["columnId"],
          assignee: request.params["assignee"],
          labelId: request.params["labelId"],
          priority: request.params["priority"],
          isArchived: request.params["isArchived"],
          text: request.params["text"],
        }),
      ),
    unarchiveTask: (request: { params: { readonly boardId: string; readonly taskId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsUnarchiveTask(
          resolvedProjectId,
          request.params["boardId"],
          request.params["taskId"],
        ),
      ),
    updateColumn: (request: {
      params: { readonly boardId: string; readonly columnId: string };
      payload: Parameters<VoidhashCoreClient["boardsUpdateColumn"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsUpdateColumn(
          resolvedProjectId,
          request.params["boardId"],
          request.params["columnId"],
          request.payload,
        ),
      ),
    updateLabel: (request: {
      params: { readonly boardId: string; readonly labelId: string };
      payload: Parameters<VoidhashCoreClient["boardsUpdateLabel"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsUpdateLabel(
          resolvedProjectId,
          request.params["boardId"],
          request.params["labelId"],
          request.payload,
        ),
      ),
    updateTask: (request: {
      params: { readonly boardId: string; readonly taskId: string };
      payload: Parameters<VoidhashCoreClient["boardsUpdateTask"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.boardsUpdateTask(
          resolvedProjectId,
          request.params["boardId"],
          request.params["taskId"],
          request.payload,
        ),
      ),
  },
  comments: {
    addReaction: (request: { params: { readonly commentId: string; readonly emoji: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.commentsAddReaction(
          resolvedProjectId,
          request.params["commentId"],
          request.params["emoji"],
        ),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["commentsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.commentsCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly commentId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.commentsDelete(resolvedProjectId, request.params["commentId"]),
      ),
    list: (request: {
      params: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly subjectType: string;
        readonly subjectId: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.commentsList(resolvedProjectId, {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          subjectType: request.params["subjectType"],
          subjectId: request.params["subjectId"],
        }),
      ),
    removeReaction: (request: { params: { readonly commentId: string; readonly emoji: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.commentsRemoveReaction(
          resolvedProjectId,
          request.params["commentId"],
          request.params["emoji"],
        ),
      ),
    update: (request: {
      params: { readonly commentId: string };
      payload: Parameters<VoidhashCoreClient["commentsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.commentsUpdate(resolvedProjectId, request.params["commentId"], request.payload),
      ),
  },
  connectedApps: {
    delete: (request: { params: { readonly connectedAppId: string } }) =>
      client.connectedAppsDelete(request.params["connectedAppId"]),
    get: (request: { params: { readonly connectedAppId: string } }) =>
      client.connectedAppsGet(request.params["connectedAppId"]),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      client.connectedAppsList({
        cursor: request?.params?.["cursor"],
        limit: request?.params?.["limit"],
      }),
    update: (request: {
      params: { readonly connectedAppId: string };
      payload: Parameters<VoidhashCoreClient["connectedAppsUpdate"]>[1];
    }) => client.connectedAppsUpdate(request.params["connectedAppId"], request.payload),
  },
  credits: {
    archiveCurrency: (request: { params: { readonly creditCurrencyId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsArchiveCurrency(resolvedProjectId, request.params["creditCurrencyId"]),
      ),
    createCurrency: (request: {
      payload: Parameters<VoidhashCoreClient["creditsCreateCurrency"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsCreateCurrency(resolvedProjectId, request.payload),
      ),
    createTransaction: (request: {
      params: { readonly "idempotency-key": string };
      payload: Parameters<VoidhashCoreClient["creditsCreateTransaction"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsCreateTransaction(resolvedProjectId, {
          params: { "idempotency-key": request.params["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    getBalances: (request?: {
      params?: { readonly personId?: string; readonly distinctId?: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsGetBalances(resolvedProjectId, {
          personId: request?.params?.["personId"],
          distinctId: request?.params?.["distinctId"],
        }),
      ),
    getCurrency: (request: { params: { readonly creditCurrencyId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsGetCurrency(resolvedProjectId, request.params["creditCurrencyId"]),
      ),
    listCurrencies: (request?: {
      params?: { readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsListCurrencies(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    listTransactions: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly personId?: string;
        readonly distinctId?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsListTransactions(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          personId: request?.params?.["personId"],
          distinctId: request?.params?.["distinctId"],
        }),
      ),
    unarchiveCurrency: (request: { params: { readonly creditCurrencyId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsUnarchiveCurrency(resolvedProjectId, request.params["creditCurrencyId"]),
      ),
    updateCurrency: (request: {
      params: { readonly creditCurrencyId: string };
      payload: Parameters<VoidhashCoreClient["creditsUpdateCurrency"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.creditsUpdateCurrency(
          resolvedProjectId,
          request.params["creditCurrencyId"],
          request.payload,
        ),
      ),
  },
  errorIssues: {
    get: (request: { params: { readonly errorId: string; readonly days?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.errorIssuesGet(resolvedProjectId, request.params["errorId"], {
          days: request.params["days"],
        }),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly status?: "open" | "resolved" | "ignored";
        readonly sort?: "last_seen" | "occurrences" | "people";
        readonly version?: string;
        readonly platform?: string;
        readonly days?: number;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.errorIssuesList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          status: request?.params?.["status"],
          sort: request?.params?.["sort"],
          version: request?.params?.["version"],
          platform: request?.params?.["platform"],
          days: request?.params?.["days"],
        }),
      ),
    listOccurrences: (request: {
      params: { readonly errorId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.errorIssuesListOccurrences(resolvedProjectId, request.params["errorId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    listTrail: (request: {
      params: {
        readonly errorId: string;
        readonly occurrenceId: string;
        readonly cursor?: string;
        readonly limit?: number;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.errorIssuesListTrail(
          resolvedProjectId,
          request.params["errorId"],
          request.params["occurrenceId"],
          { cursor: request.params["cursor"], limit: request.params["limit"] },
        ),
      ),
    update: (request: {
      params: { readonly errorId: string };
      payload: Parameters<VoidhashCoreClient["errorIssuesUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.errorIssuesUpdate(resolvedProjectId, request.params["errorId"], request.payload),
      ),
  },
  events: {
    list: (request?: {
      params?: { readonly cursor?: string; readonly limit?: number; readonly name?: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.eventsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          name: request?.params?.["name"],
        }),
      ),
  },
  experiments: {
    archive: (request: { params: { readonly experimentId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsArchive(resolvedProjectId, request.params["experimentId"]),
      ),
    conclude: (request: {
      params: { readonly experimentId: string };
      payload: Parameters<VoidhashCoreClient["experimentsConclude"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsConclude(
          resolvedProjectId,
          request.params["experimentId"],
          request.payload,
        ),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["experimentsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsCreate(resolvedProjectId, request.payload),
      ),
    deployVariant: (request: {
      params: { readonly experimentId: string; readonly variantId: string };
      payload: Parameters<VoidhashCoreClient["experimentsDeployVariant"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsDeployVariant(
          resolvedProjectId,
          request.params["experimentId"],
          request.params["variantId"],
          request.payload,
        ),
      ),
    get: (request: { params: { readonly experimentId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsGet(resolvedProjectId, request.params["experimentId"]),
      ),
    getResults: (request: { params: { readonly experimentId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsGetResults(resolvedProjectId, request.params["experimentId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly status?: "draft" | "running" | "paused" | "concluded";
        readonly isArchived?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          status: request?.params?.["status"],
          isArchived: request?.params?.["isArchived"],
        }),
      ),
    listVariants: (request: {
      params: { readonly experimentId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsListVariants(resolvedProjectId, request.params["experimentId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    pause: (request: { params: { readonly experimentId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsPause(resolvedProjectId, request.params["experimentId"]),
      ),
    replaceVariants: (request: {
      params: { readonly experimentId: string };
      payload: Parameters<VoidhashCoreClient["experimentsReplaceVariants"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsReplaceVariants(
          resolvedProjectId,
          request.params["experimentId"],
          request.payload,
        ),
      ),
    start: (request: { params: { readonly experimentId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsStart(resolvedProjectId, request.params["experimentId"]),
      ),
    unarchive: (request: { params: { readonly experimentId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsUnarchive(resolvedProjectId, request.params["experimentId"]),
      ),
    update: (request: {
      params: { readonly experimentId: string };
      payload: Parameters<VoidhashCoreClient["experimentsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.experimentsUpdate(
          resolvedProjectId,
          request.params["experimentId"],
          request.payload,
        ),
      ),
  },
  featureFlags: {
    archive: (request: { params: { readonly featureFlagId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsArchive(resolvedProjectId, request.params["featureFlagId"]),
      ),
    clearEnvironment: (request: {
      params: { readonly featureFlagId: string; readonly environment: "production" | "test" };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsClearEnvironment(
          resolvedProjectId,
          request.params["featureFlagId"],
          request.params["environment"],
        ),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["featureFlagsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsCreate(resolvedProjectId, request.payload),
      ),
    evaluate: (request: { payload: Parameters<VoidhashCoreClient["featureFlagsEvaluate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsEvaluate(resolvedProjectId, request.payload),
      ),
    get: (request: { params: { readonly featureFlagId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsGet(resolvedProjectId, request.params["featureFlagId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly key?: string;
        readonly isArchived?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          key: request?.params?.["key"],
          isArchived: request?.params?.["isArchived"],
        }),
      ),
    listOverrides: (request: {
      params: {
        readonly featureFlagId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly environment?: "production" | "test";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsListOverrides(resolvedProjectId, request.params["featureFlagId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          environment: request.params["environment"],
        }),
      ),
    listOverridesByIdentity: (request: {
      params: { readonly cursor?: string; readonly limit?: number; readonly identity: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsListOverridesByIdentity(resolvedProjectId, {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          identity: request.params["identity"],
        }),
      ),
    listVariants: (request: {
      params: { readonly featureFlagId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsListVariants(resolvedProjectId, request.params["featureFlagId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    removeOverride: (request: {
      params: {
        readonly featureFlagId: string;
        readonly identity: string;
        readonly environment?: "production" | "test";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsRemoveOverride(
          resolvedProjectId,
          request.params["featureFlagId"],
          request.params["identity"],
          { environment: request.params["environment"] },
        ),
      ),
    replaceVariants: (request: {
      params: { readonly featureFlagId: string };
      payload: Parameters<VoidhashCoreClient["featureFlagsReplaceVariants"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsReplaceVariants(
          resolvedProjectId,
          request.params["featureFlagId"],
          request.payload,
        ),
      ),
    setEnvironment: (request: {
      params: { readonly featureFlagId: string; readonly environment: "production" | "test" };
      payload: Parameters<VoidhashCoreClient["featureFlagsSetEnvironment"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsSetEnvironment(
          resolvedProjectId,
          request.params["featureFlagId"],
          request.params["environment"],
          request.payload,
        ),
      ),
    unarchive: (request: { params: { readonly featureFlagId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsUnarchive(resolvedProjectId, request.params["featureFlagId"]),
      ),
    update: (request: {
      params: { readonly featureFlagId: string };
      payload: Parameters<VoidhashCoreClient["featureFlagsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsUpdate(
          resolvedProjectId,
          request.params["featureFlagId"],
          request.payload,
        ),
      ),
    upsertOverride: (request: {
      params: {
        readonly featureFlagId: string;
        readonly identity: string;
        readonly environment?: "production" | "test";
      };
      payload: Parameters<VoidhashCoreClient["featureFlagsUpsertOverride"]>[3]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.featureFlagsUpsertOverride(
          resolvedProjectId,
          request.params["featureFlagId"],
          request.params["identity"],
          { params: { environment: request.params["environment"] }, payload: request.payload },
        ),
      ),
  },
  feedback: {
    create: (request: { payload: Parameters<VoidhashCoreClient["feedbackCreate"]>[0] }) =>
      client.feedbackCreate(request.payload),
  },
  files: {
    archive: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.filesArchive(resolvedProjectId, request.params["fileId"]),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["filesCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.filesCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.filesDelete(resolvedProjectId, request.params["fileId"]),
      ),
    get: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.filesGet(resolvedProjectId, request.params["fileId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly parentId?: string;
        readonly kind?: "folder" | "board" | "dashboard" | "report";
        readonly isArchived?: "true" | "false";
        readonly sort?: "name" | "recent";
        readonly search?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.filesList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          parentId: request?.params?.["parentId"],
          kind: request?.params?.["kind"],
          isArchived: request?.params?.["isArchived"],
          sort: request?.params?.["sort"],
          search: request?.params?.["search"],
        }),
      ),
    unarchive: (request: { params: { readonly fileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.filesUnarchive(resolvedProjectId, request.params["fileId"]),
      ),
    update: (request: {
      params: { readonly fileId: string };
      payload: Parameters<VoidhashCoreClient["filesUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.filesUpdate(resolvedProjectId, request.params["fileId"], request.payload),
      ),
  },
  flows: {
    addLocation: (request: { params: { readonly flowId: string; readonly locationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsAddLocation(
          resolvedProjectId,
          request.params["flowId"],
          request.params["locationId"],
        ),
      ),
    archive: (request: { params: { readonly flowId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsArchive(resolvedProjectId, request.params["flowId"]),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["flowsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsCreate(resolvedProjectId, request.payload),
      ),
    createBuild: (request: {
      params: { readonly flowId: string };
      payload: Parameters<VoidhashCoreClient["flowsCreateBuild"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsCreateBuild(resolvedProjectId, request.params["flowId"], request.payload),
      ),
    delete: (request: { params: { readonly flowId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsDelete(resolvedProjectId, request.params["flowId"]),
      ),
    deployBuild: (request: { params: { readonly flowId: string; readonly buildId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsDeployBuild(
          resolvedProjectId,
          request.params["flowId"],
          request.params["buildId"],
        ),
      ),
    duplicate: (request: {
      params: { readonly flowId: string };
      payload: Parameters<VoidhashCoreClient["flowsDuplicate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsDuplicate(resolvedProjectId, request.params["flowId"], request.payload),
      ),
    get: (request: { params: { readonly flowId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsGet(resolvedProjectId, request.params["flowId"]),
      ),
    getBuild: (request: { params: { readonly flowId: string; readonly buildId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsGetBuild(
          resolvedProjectId,
          request.params["flowId"],
          request.params["buildId"],
        ),
      ),
    getBuildWithdrawal: (request: {
      params: { readonly flowId: string; readonly buildId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsGetBuildWithdrawal(
          resolvedProjectId,
          request.params["flowId"],
          request.params["buildId"],
        ),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly isArchived?: "true" | "false";
        readonly slug?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          isArchived: request?.params?.["isArchived"],
          slug: request?.params?.["slug"],
        }),
      ),
    listBuilds: (request: {
      params: {
        readonly flowId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly isWithdrawn?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsListBuilds(resolvedProjectId, request.params["flowId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          isWithdrawn: request.params["isWithdrawn"],
        }),
      ),
    listLocations: (request: {
      params: { readonly flowId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsListLocations(resolvedProjectId, request.params["flowId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    listUses: (request: {
      params: { readonly flowId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsListUses(resolvedProjectId, request.params["flowId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    removeLocation: (request: {
      params: { readonly flowId: string; readonly locationId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsRemoveLocation(
          resolvedProjectId,
          request.params["flowId"],
          request.params["locationId"],
        ),
      ),
    setEnvironment: (request: {
      params: { readonly flowId: string; readonly environment: "production" | "test" };
      payload: Parameters<VoidhashCoreClient["flowsSetEnvironment"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsSetEnvironment(
          resolvedProjectId,
          request.params["flowId"],
          request.params["environment"],
          request.payload,
        ),
      ),
    unarchive: (request: { params: { readonly flowId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsUnarchive(resolvedProjectId, request.params["flowId"]),
      ),
    update: (request: {
      params: { readonly flowId: string };
      payload: Parameters<VoidhashCoreClient["flowsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsUpdate(resolvedProjectId, request.params["flowId"], request.payload),
      ),
    withdrawBuild: (request: { params: { readonly flowId: string; readonly buildId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowsWithdrawBuild(
          resolvedProjectId,
          request.params["flowId"],
          request.params["buildId"],
        ),
      ),
  },
  flowTemplates: {
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.flowTemplatesList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
  },
  identityVerification: {
    get: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.identityVerificationGet(resolvedProjectId),
      ),
    getStats: (request?: { params?: { readonly days?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.identityVerificationGetStats(resolvedProjectId, { days: request?.params?.["days"] }),
      ),
  },
  inbox: {
    archive: (request: { payload: Parameters<VoidhashCoreClient["inboxArchive"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.inboxArchive(resolvedProjectId, request.payload),
      ),
    getUnreadCount: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.inboxGetUnreadCount(resolvedProjectId),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly isUnread?: "true" | "false";
        readonly isArchived?: "true" | "false";
        readonly isNotice?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.inboxList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          isUnread: request?.params?.["isUnread"],
          isArchived: request?.params?.["isArchived"],
          isNotice: request?.params?.["isNotice"],
        }),
      ),
    markRead: (request: { payload: Parameters<VoidhashCoreClient["inboxMarkRead"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.inboxMarkRead(resolvedProjectId, request.payload),
      ),
    markUnread: (request: { payload: Parameters<VoidhashCoreClient["inboxMarkUnread"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.inboxMarkUnread(resolvedProjectId, request.payload),
      ),
    unarchive: (request: { payload: Parameters<VoidhashCoreClient["inboxUnarchive"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.inboxUnarchive(resolvedProjectId, request.payload),
      ),
  },
  ingestPolicy: {
    get: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.ingestPolicyGet(resolvedProjectId)),
    upsertBuiltinEvent: (request: {
      params: { readonly key: string };
      payload: Parameters<VoidhashCoreClient["ingestPolicyUpsertBuiltinEvent"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.ingestPolicyUpsertBuiltinEvent(
          resolvedProjectId,
          request.params["key"],
          request.payload,
        ),
      ),
    upsertCustomEvent: (request: {
      params: { readonly eventName: string };
      payload: Parameters<VoidhashCoreClient["ingestPolicyUpsertCustomEvent"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.ingestPolicyUpsertCustomEvent(
          resolvedProjectId,
          request.params["eventName"],
          request.payload,
        ),
      ),
  },
  locations: {
    archive: (request: { params: { readonly locationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsArchive(resolvedProjectId, request.params["locationId"]),
      ),
    clearShowing: (request: {
      params: { readonly locationId: string; readonly environment?: "production" | "test" };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsClearShowing(resolvedProjectId, request.params["locationId"], {
          environment: request.params["environment"],
        }),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["locationsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsCreate(resolvedProjectId, request.payload),
      ),
    get: (request: { params: { readonly locationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsGet(resolvedProjectId, request.params["locationId"]),
      ),
    getDefaultAnswer: (request: {
      params: { readonly locationId: string; readonly interfaceRevision?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsGetDefaultAnswer(resolvedProjectId, request.params["locationId"], {
          interfaceRevision: request.params["interfaceRevision"],
        }),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly isArchived?: "true" | "false";
        readonly slug?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          isArchived: request?.params?.["isArchived"],
          slug: request?.params?.["slug"],
        }),
      ),
    listPins: (request: {
      params: {
        readonly locationId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly environment?: "production" | "test";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsListPins(resolvedProjectId, request.params["locationId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          environment: request.params["environment"],
        }),
      ),
    listRules: (request: {
      params: {
        readonly locationId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly environment?: "production" | "test";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsListRules(resolvedProjectId, request.params["locationId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          environment: request.params["environment"],
        }),
      ),
    listShowings: (request: {
      params: { readonly locationId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsListShowings(resolvedProjectId, request.params["locationId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    removePin: (request: {
      params: {
        readonly locationId: string;
        readonly identity: string;
        readonly environment?: "production" | "test";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsRemovePin(
          resolvedProjectId,
          request.params["locationId"],
          request.params["identity"],
          { environment: request.params["environment"] },
        ),
      ),
    replaceRules: (request: {
      params: { readonly locationId: string; readonly environment?: "production" | "test" };
      payload: Parameters<VoidhashCoreClient["locationsReplaceRules"]>[2]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsReplaceRules(resolvedProjectId, request.params["locationId"], {
          params: { environment: request.params["environment"] },
          payload: request.payload,
        }),
      ),
    setInterface: (request: {
      params: { readonly locationId: string };
      payload: Parameters<VoidhashCoreClient["locationsSetInterface"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsSetInterface(
          resolvedProjectId,
          request.params["locationId"],
          request.payload,
        ),
      ),
    setShowing: (request: {
      params: { readonly locationId: string; readonly environment?: "production" | "test" };
      payload: Parameters<VoidhashCoreClient["locationsSetShowing"]>[2]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsSetShowing(resolvedProjectId, request.params["locationId"], {
          params: { environment: request.params["environment"] },
          payload: request.payload,
        }),
      ),
    update: (request: {
      params: { readonly locationId: string };
      payload: Parameters<VoidhashCoreClient["locationsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsUpdate(resolvedProjectId, request.params["locationId"], request.payload),
      ),
    upsertPin: (request: {
      params: {
        readonly locationId: string;
        readonly identity: string;
        readonly environment?: "production" | "test";
      };
      payload: Parameters<VoidhashCoreClient["locationsUpsertPin"]>[3]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.locationsUpsertPin(
          resolvedProjectId,
          request.params["locationId"],
          request.params["identity"],
          { params: { environment: request.params["environment"] }, payload: request.payload },
        ),
      ),
  },
  me: {
    get: () => client.meGet(),
    removeAvatar: () => client.meRemoveAvatar(),
    setAvatar: (request: { payload: Parameters<VoidhashCoreClient["meSetAvatar"]>[0] }) =>
      client.meSetAvatar(request.payload),
  },
  metaMeasurement: {
    getSettings: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.metaMeasurementGetSettings(resolvedProjectId),
      ),
    updateSettings: (request: {
      payload: Parameters<VoidhashCoreClient["metaMeasurementUpdateSettings"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.metaMeasurementUpdateSettings(resolvedProjectId, request.payload),
      ),
  },
  notices: {
    getPreferences: (request: { params: { readonly organizationId: string } }) =>
      client.noticesGetPreferences(request.params["organizationId"]),
    updatePreferences: (request: {
      params: { readonly organizationId: string };
      payload: Parameters<VoidhashCoreClient["noticesUpdatePreferences"]>[1];
    }) => client.noticesUpdatePreferences(request.params["organizationId"], request.payload),
  },
  organizationInvitations: {
    create: (request: {
      params: { readonly organizationId: string };
      payload: Parameters<VoidhashCoreClient["organizationInvitationsCreate"]>[1];
    }) => client.organizationInvitationsCreate(request.params["organizationId"], request.payload),
    delete: (request: {
      params: { readonly organizationId: string; readonly invitationId: string };
    }) =>
      client.organizationInvitationsDelete(
        request.params["organizationId"],
        request.params["invitationId"],
      ),
    get: (request: {
      params: { readonly organizationId: string; readonly invitationId: string };
    }) =>
      client.organizationInvitationsGet(
        request.params["organizationId"],
        request.params["invitationId"],
      ),
    list: (request: {
      params: {
        readonly organizationId: string;
        readonly cursor?: string;
        readonly limit?: number;
      };
    }) =>
      client.organizationInvitationsList(request.params["organizationId"], {
        cursor: request.params["cursor"],
        limit: request.params["limit"],
      }),
  },
  organizationMembers: {
    create: (request: {
      params: { readonly organizationId: string };
      payload: Parameters<VoidhashCoreClient["organizationMembersCreate"]>[1];
    }) => client.organizationMembersCreate(request.params["organizationId"], request.payload),
    delete: (request: { params: { readonly organizationId: string; readonly memberId: string } }) =>
      client.organizationMembersDelete(
        request.params["organizationId"],
        request.params["memberId"],
      ),
    get: (request: { params: { readonly organizationId: string; readonly memberId: string } }) =>
      client.organizationMembersGet(request.params["organizationId"], request.params["memberId"]),
    list: (request: {
      params: {
        readonly organizationId: string;
        readonly cursor?: string;
        readonly limit?: number;
      };
    }) =>
      client.organizationMembersList(request.params["organizationId"], {
        cursor: request.params["cursor"],
        limit: request.params["limit"],
      }),
    update: (request: {
      params: { readonly organizationId: string; readonly memberId: string };
      payload: Parameters<VoidhashCoreClient["organizationMembersUpdate"]>[2];
    }) =>
      client.organizationMembersUpdate(
        request.params["organizationId"],
        request.params["memberId"],
        request.payload,
      ),
  },
  organizations: {
    create: (request: { payload: Parameters<VoidhashCoreClient["organizationsCreate"]>[0] }) =>
      client.organizationsCreate(request.payload),
    delete: (request: { params: { readonly organizationId: string } }) =>
      client.organizationsDelete(request.params["organizationId"]),
    get: (request: { params: { readonly organizationId: string } }) =>
      client.organizationsGet(request.params["organizationId"]),
    getSettings: (request: { params: { readonly organizationId: string } }) =>
      client.organizationsGetSettings(request.params["organizationId"]),
    list: (request?: {
      params?: { readonly cursor?: string; readonly limit?: number; readonly slug?: string };
    }) =>
      client.organizationsList({
        cursor: request?.params?.["cursor"],
        limit: request?.params?.["limit"],
        slug: request?.params?.["slug"],
      }),
    removeAvatar: (request: { params: { readonly organizationId: string } }) =>
      client.organizationsRemoveAvatar(request.params["organizationId"]),
    setAvatar: (request: {
      params: { readonly organizationId: string };
      payload: Parameters<VoidhashCoreClient["organizationsSetAvatar"]>[1];
    }) => client.organizationsSetAvatar(request.params["organizationId"], request.payload),
    update: (request: {
      params: { readonly organizationId: string };
      payload: Parameters<VoidhashCoreClient["organizationsUpdate"]>[1];
    }) => client.organizationsUpdate(request.params["organizationId"], request.payload),
    updateSettings: (request: {
      params: { readonly organizationId: string };
      payload: Parameters<VoidhashCoreClient["organizationsUpdateSettings"]>[1];
    }) => client.organizationsUpdateSettings(request.params["organizationId"], request.payload),
  },
  participants: {
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.participantsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
  },
  paymentProviderHistoryImports: {
    addIdentifiers: (request: {
      params: { readonly paymentProviderId: string; readonly importId: string };
      payload: Parameters<VoidhashCoreClient["paymentProviderHistoryImportsAddIdentifiers"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderHistoryImportsAddIdentifiers(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["importId"],
          request.payload,
        ),
      ),
    cancel: (request: {
      params: { readonly paymentProviderId: string; readonly importId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderHistoryImportsCancel(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["importId"],
        ),
      ),
    conclude: (request: {
      params: { readonly paymentProviderId: string; readonly importId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderHistoryImportsConclude(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["importId"],
        ),
      ),
    create: (request: {
      params: { readonly paymentProviderId: string };
      payload: Parameters<VoidhashCoreClient["paymentProviderHistoryImportsCreate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderHistoryImportsCreate(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.payload,
        ),
      ),
    get: (request: { params: { readonly paymentProviderId: string; readonly importId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderHistoryImportsGet(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["importId"],
        ),
      ),
    list: (request: {
      params: {
        readonly paymentProviderId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly environment?: "production" | "test";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderHistoryImportsList(
          resolvedProjectId,
          request.params["paymentProviderId"],
          {
            cursor: request.params["cursor"],
            limit: request.params["limit"],
            environment: request.params["environment"],
          },
        ),
      ),
    listIdentifiers: (request: {
      params: {
        readonly paymentProviderId: string;
        readonly importId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly outcome?:
          | "pending"
          | "imported"
          | "already_known"
          | "waiting_for_product"
          | "not_found"
          | "other_environment"
          | "no_longer_available"
          | "not_paid"
          | "other_app"
          | "invalid";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderHistoryImportsListIdentifiers(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["importId"],
          {
            cursor: request.params["cursor"],
            limit: request.params["limit"],
            outcome: request.params["outcome"],
          },
        ),
      ),
  },
  paymentProviderProducts: {
    activate: (request: {
      params: { readonly paymentProviderId: string; readonly mappingId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsActivate(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["mappingId"],
        ),
      ),
    create: (request: {
      params: { readonly paymentProviderId: string };
      payload: Parameters<VoidhashCoreClient["paymentProviderProductsCreate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsCreate(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.payload,
        ),
      ),
    delete: (request: {
      params: { readonly paymentProviderId: string; readonly mappingId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsDelete(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["mappingId"],
        ),
      ),
    explainMove: (request: {
      params: { readonly paymentProviderId: string; readonly mappingId: string };
      payload: Parameters<VoidhashCoreClient["paymentProviderProductsExplainMove"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsExplainMove(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["mappingId"],
          request.payload,
        ),
      ),
    get: (request: {
      params: { readonly paymentProviderId: string; readonly mappingId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsGet(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["mappingId"],
        ),
      ),
    list: (request: {
      params: {
        readonly paymentProviderId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly productId?: string;
        readonly providerProductKey?: string;
        readonly isActive?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsList(resolvedProjectId, request.params["paymentProviderId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          productId: request.params["productId"],
          providerProductKey: request.params["providerProductKey"],
          isActive: request.params["isActive"],
        }),
      ),
    move: (request: {
      params: { readonly paymentProviderId: string; readonly mappingId: string };
      payload: Parameters<VoidhashCoreClient["paymentProviderProductsMove"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsMove(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["mappingId"],
          request.payload,
        ),
      ),
    sell: (request: {
      params: { readonly paymentProviderId: string; readonly mappingId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsSell(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["mappingId"],
        ),
      ),
    update: (request: {
      params: { readonly paymentProviderId: string; readonly mappingId: string };
      payload: Parameters<VoidhashCoreClient["paymentProviderProductsUpdate"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProviderProductsUpdate(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["mappingId"],
          request.payload,
        ),
      ),
  },
  paymentProviders: {
    create: (request: { payload: Parameters<VoidhashCoreClient["paymentProvidersCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly paymentProviderId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersDelete(resolvedProjectId, request.params["paymentProviderId"]),
      ),
    get: (request: { params: { readonly paymentProviderId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersGet(resolvedProjectId, request.params["paymentProviderId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly type?: "app_store" | "google_play" | "stripe" | "payment_source";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          type: request?.params?.["type"],
        }),
      ),
    listCatalog: (request: {
      params: {
        readonly paymentProviderId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly isUnmapped?: "true" | "false";
        readonly refresh?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersListCatalog(resolvedProjectId, request.params["paymentProviderId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          isUnmapped: request.params["isUnmapped"],
          refresh: request.params["refresh"],
        }),
      ),
    listUnmappedProducts: (request: {
      params: {
        readonly paymentProviderId: string;
        readonly cursor?: string;
        readonly limit?: number;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersListUnmappedProducts(
          resolvedProjectId,
          request.params["paymentProviderId"],
          { cursor: request.params["cursor"], limit: request.params["limit"] },
        ),
      ),
    reportCoverage: (request: {
      payload: Parameters<VoidhashCoreClient["paymentProvidersReportCoverage"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersReportCoverage(resolvedProjectId, request.payload),
      ),
    test: (request: {
      params: { readonly paymentProviderId: string; readonly environment?: "production" | "test" };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersTest(resolvedProjectId, request.params["paymentProviderId"], {
          environment: request.params["environment"],
        }),
      ),
    update: (request: {
      params: { readonly paymentProviderId: string };
      payload: Parameters<VoidhashCoreClient["paymentProvidersUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentProvidersUpdate(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.payload,
        ),
      ),
  },
  paymentSources: {
    cancelSubscription: (request: {
      params: { readonly paymentProviderId: string; readonly externalId: string };
      payload: Parameters<VoidhashCoreClient["paymentSourcesCancelSubscription"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentSourcesCancelSubscription(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["externalId"],
          request.payload,
        ),
      ),
    refundTransaction: (request: {
      params: { readonly paymentProviderId: string; readonly externalId: string };
      payload: Parameters<VoidhashCoreClient["paymentSourcesRefundTransaction"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentSourcesRefundTransaction(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["externalId"],
          request.payload,
        ),
      ),
    upsertSubscription: (request: {
      params: { readonly paymentProviderId: string; readonly externalId: string };
      payload: Parameters<VoidhashCoreClient["paymentSourcesUpsertSubscription"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentSourcesUpsertSubscription(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["externalId"],
          request.payload,
        ),
      ),
    upsertTransaction: (request: {
      params: { readonly paymentProviderId: string; readonly externalId: string };
      payload: Parameters<VoidhashCoreClient["paymentSourcesUpsertTransaction"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.paymentSourcesUpsertTransaction(
          resolvedProjectId,
          request.params["paymentProviderId"],
          request.params["externalId"],
          request.payload,
        ),
      ),
  },
  perks: {
    create: (request: { payload: Parameters<VoidhashCoreClient["perksCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.perksCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly perkId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.perksDelete(resolvedProjectId, request.params["perkId"]),
      ),
    get: (request: { params: { readonly perkId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.perksGet(resolvedProjectId, request.params["perkId"]),
      ),
    list: (request?: {
      params?: { readonly cursor?: string; readonly limit?: number; readonly slug?: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.perksList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          slug: request?.params?.["slug"],
        }),
      ),
    update: (request: {
      params: { readonly perkId: string };
      payload: Parameters<VoidhashCoreClient["perksUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.perksUpdate(resolvedProjectId, request.params["perkId"], request.payload),
      ),
  },
  personImports: {
    addRows: (request: {
      params: { readonly importId: string };
      payload: Parameters<VoidhashCoreClient["personImportsAddRows"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsAddRows(resolvedProjectId, request.params["importId"], request.payload),
      ),
    cancel: (request: { params: { readonly importId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsCancel(resolvedProjectId, request.params["importId"]),
      ),
    conclude: (request: {
      params: { readonly importId: string };
      payload: Parameters<VoidhashCoreClient["personImportsConclude"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsConclude(
          resolvedProjectId,
          request.params["importId"],
          request.payload,
        ),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["personImportsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsCreate(resolvedProjectId, request.payload),
      ),
    get: (request: { params: { readonly importId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsGet(resolvedProjectId, request.params["importId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    listRows: (request: {
      params: {
        readonly importId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly outcome?: "pending" | "created" | "updated" | "unchanged" | "failed";
        readonly hasWarning?: "true" | "false";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsListRows(resolvedProjectId, request.params["importId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          outcome: request.params["outcome"],
          hasWarning: request.params["hasWarning"],
        }),
      ),
    retry: (request: { params: { readonly importId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personImportsRetry(resolvedProjectId, request.params["importId"]),
      ),
  },
  persons: {
    create: (request: { payload: Parameters<VoidhashCoreClient["personsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsCreate(resolvedProjectId, request.payload),
      ),
    createErasure: (request: {
      payload: Parameters<VoidhashCoreClient["personsCreateErasure"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsCreateErasure(resolvedProjectId, request.payload),
      ),
    createGrant: (request: {
      params: { readonly personId: string; readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["personsCreateGrant"]>[2]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsCreateGrant(resolvedProjectId, request.params["personId"], {
          params: { "idempotency-key": request.params["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    get: (request: { params: { readonly personId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsGet(resolvedProjectId, request.params["personId"]),
      ),
    getErasure: (request: { params: { readonly erasureId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsGetErasure(resolvedProjectId, request.params["erasureId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly distinctId?: string;
        readonly email?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          distinctId: request?.params?.["distinctId"],
          email: request?.params?.["email"],
        }),
      ),
    listEntitlements: (request: {
      params: { readonly personId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsListEntitlements(resolvedProjectId, request.params["personId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    listGrants: (request: {
      params: { readonly personId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsListGrants(resolvedProjectId, request.params["personId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    listPurchases: (request: {
      params: { readonly personId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsListPurchases(resolvedProjectId, request.params["personId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    listPushTopics: (request: {
      params: { readonly personId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsListPushTopics(resolvedProjectId, request.params["personId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    listSubscriptions: (request: {
      params: { readonly personId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsListSubscriptions(resolvedProjectId, request.params["personId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    revokeGrant: (request: { params: { readonly personId: string; readonly grantId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsRevokeGrant(
          resolvedProjectId,
          request.params["personId"],
          request.params["grantId"],
        ),
      ),
    setPushTopic: (request: {
      params: { readonly personId: string; readonly topicId: string };
      payload: Parameters<VoidhashCoreClient["personsSetPushTopic"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsSetPushTopic(
          resolvedProjectId,
          request.params["personId"],
          request.params["topicId"],
          request.payload,
        ),
      ),
    update: (request: {
      params: { readonly personId: string };
      payload: Parameters<VoidhashCoreClient["personsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.personsUpdate(resolvedProjectId, request.params["personId"], request.payload),
      ),
  },
  products: {
    addPerk: (request: { params: { readonly productId: string; readonly perkId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsAddPerk(
          resolvedProjectId,
          request.params["productId"],
          request.params["perkId"],
        ),
      ),
    create: (request: { payload: Parameters<VoidhashCoreClient["productsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly productId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsDelete(resolvedProjectId, request.params["productId"]),
      ),
    get: (request: { params: { readonly productId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsGet(resolvedProjectId, request.params["productId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly type?: "subscription" | "one_time" | "one_time_consumable";
        readonly slug?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          type: request?.params?.["type"],
          slug: request?.params?.["slug"],
        }),
      ),
    listCredits: (request: {
      params: { readonly productId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsListCredits(resolvedProjectId, request.params["productId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    listPerks: (request: {
      params: { readonly productId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsListPerks(resolvedProjectId, request.params["productId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    removeCredit: (request: {
      params: { readonly productId: string; readonly creditCurrencyId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsRemoveCredit(
          resolvedProjectId,
          request.params["productId"],
          request.params["creditCurrencyId"],
        ),
      ),
    removePerk: (request: { params: { readonly productId: string; readonly perkId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsRemovePerk(
          resolvedProjectId,
          request.params["productId"],
          request.params["perkId"],
        ),
      ),
    update: (request: {
      params: { readonly productId: string };
      payload: Parameters<VoidhashCoreClient["productsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsUpdate(resolvedProjectId, request.params["productId"], request.payload),
      ),
    upsertCredit: (request: {
      params: { readonly productId: string; readonly creditCurrencyId: string };
      payload: Parameters<VoidhashCoreClient["productsUpsertCredit"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.productsUpsertCredit(
          resolvedProjectId,
          request.params["productId"],
          request.params["creditCurrencyId"],
          request.payload,
        ),
      ),
  },
  projects: {
    create: (request: {
      params: { readonly organizationId: string };
      payload: Parameters<VoidhashCoreClient["projectsCreate"]>[1];
    }) => client.projectsCreate(request.params["organizationId"], request.payload),
    delete: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.projectsDelete(resolvedProjectId)),
    get: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.projectsGet(resolvedProjectId)),
    getSettings: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.projectsGetSettings(resolvedProjectId),
      ),
    getSetup: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.projectsGetSetup(resolvedProjectId)),
    list: (request: {
      params: {
        readonly organizationId: string;
        readonly cursor?: string;
        readonly limit?: number;
      };
    }) =>
      client.projectsList(request.params["organizationId"], {
        cursor: request.params["cursor"],
        limit: request.params["limit"],
      }),
    removeAvatar: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.projectsRemoveAvatar(resolvedProjectId),
      ),
    setAvatar: (request: { payload: Parameters<VoidhashCoreClient["projectsSetAvatar"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.projectsSetAvatar(resolvedProjectId, request.payload),
      ),
    startSetupRequest: (request: {
      payload: Parameters<VoidhashCoreClient["projectsStartSetupRequest"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.projectsStartSetupRequest(resolvedProjectId, request.payload),
      ),
    update: (request: { payload: Parameters<VoidhashCoreClient["projectsUpdate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.projectsUpdate(resolvedProjectId, request.payload),
      ),
    updateSettings: (request: {
      payload: Parameters<VoidhashCoreClient["projectsUpdateSettings"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.projectsUpdateSettings(resolvedProjectId, request.payload),
      ),
  },
  pushNotificationConfigurations: {
    create: (request: {
      payload: Parameters<VoidhashCoreClient["pushNotificationConfigurationsCreate"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationConfigurationsCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly configurationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationConfigurationsDelete(
          resolvedProjectId,
          request.params["configurationId"],
        ),
      ),
    get: (request: { params: { readonly configurationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationConfigurationsGet(
          resolvedProjectId,
          request.params["configurationId"],
        ),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly type?: "fcm" | "apns" | "expo";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationConfigurationsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          type: request?.params?.["type"],
        }),
      ),
    update: (request: {
      params: { readonly configurationId: string };
      payload: Parameters<VoidhashCoreClient["pushNotificationConfigurationsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationConfigurationsUpdate(
          resolvedProjectId,
          request.params["configurationId"],
          request.payload,
        ),
      ),
  },
  pushNotifications: {
    cancel: (request: { params: { readonly pushNotificationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationsCancel(resolvedProjectId, request.params["pushNotificationId"]),
      ),
    create: (request: {
      params?: { readonly "idempotency-key"?: string };
      payload: Parameters<VoidhashCoreClient["pushNotificationsCreate"]>[1]["payload"];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationsCreate(resolvedProjectId, {
          params: { "idempotency-key": request.params?.["idempotency-key"] },
          payload: request.payload,
        }),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly status?:
          | "pending"
          | "in_progress"
          | "succeeded"
          | "partial_failed"
          | "failed"
          | "no_recipients"
          | "held"
          | "not_sent"
          | "scheduled"
          | "cancelled";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          status: request?.params?.["status"],
        }),
      ),
    listDeliveries: (request: {
      params: {
        readonly pushNotificationId: string;
        readonly cursor?: string;
        readonly limit?: number;
        readonly status?:
          | "pending"
          | "in_progress"
          | "succeeded"
          | "failed"
          | "exhausted"
          | "held"
          | "capped"
          | "unsubscribed"
          | "dropped";
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationsListDeliveries(
          resolvedProjectId,
          request.params["pushNotificationId"],
          {
            cursor: request.params["cursor"],
            limit: request.params["limit"],
            status: request.params["status"],
          },
        ),
      ),
  },
  pushNotificationSettings: {
    get: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationSettingsGet(resolvedProjectId),
      ),
    update: (request: {
      payload: Parameters<VoidhashCoreClient["pushNotificationSettingsUpdate"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationSettingsUpdate(resolvedProjectId, request.payload),
      ),
  },
  pushNotificationTopics: {
    archive: (request: { params: { readonly topicId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationTopicsArchive(resolvedProjectId, request.params["topicId"]),
      ),
    create: (request: {
      payload: Parameters<VoidhashCoreClient["pushNotificationTopicsCreate"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationTopicsCreate(resolvedProjectId, request.payload),
      ),
    get: (request: { params: { readonly topicId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationTopicsGet(resolvedProjectId, request.params["topicId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationTopicsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    unarchive: (request: { params: { readonly topicId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationTopicsUnarchive(resolvedProjectId, request.params["topicId"]),
      ),
    update: (request: {
      params: { readonly topicId: string };
      payload: Parameters<VoidhashCoreClient["pushNotificationTopicsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.pushNotificationTopicsUpdate(
          resolvedProjectId,
          request.params["topicId"],
          request.payload,
        ),
      ),
  },
  redemptions: {
    create: (request: { payload: Parameters<VoidhashCoreClient["redemptionsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.redemptionsCreate(resolvedProjectId, request.payload),
      ),
    get: (request: { params: { readonly redemptionId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.redemptionsGet(resolvedProjectId, request.params["redemptionId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly personId?: string;
        readonly distinctId?: string;
        readonly stripeCheckoutSessionId?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.redemptionsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          personId: request?.params?.["personId"],
          distinctId: request?.params?.["distinctId"],
          stripeCheckoutSessionId: request?.params?.["stripeCheckoutSessionId"],
        }),
      ),
  },
  referrals: {
    cancelReward: (request: { params: { readonly referralRewardId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.referralsCancelReward(resolvedProjectId, request.params["referralRewardId"]),
      ),
    createProgram: (request: {
      payload: Parameters<VoidhashCoreClient["referralsCreateProgram"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.referralsCreateProgram(resolvedProjectId, request.payload),
      ),
    getProgram: (request: { params: { readonly referralProgramId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.referralsGetProgram(resolvedProjectId, request.params["referralProgramId"]),
      ),
    getProgramResults: (request: { params: { readonly referralProgramId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.referralsGetProgramResults(resolvedProjectId, request.params["referralProgramId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly referralProgramId?: string;
        readonly personId?: string;
        readonly distinctId?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.referralsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          referralProgramId: request?.params?.["referralProgramId"],
          personId: request?.params?.["personId"],
          distinctId: request?.params?.["distinctId"],
        }),
      ),
    listPrograms: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.referralsListPrograms(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    updateProgram: (request: {
      params: { readonly referralProgramId: string };
      payload: Parameters<VoidhashCoreClient["referralsUpdateProgram"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.referralsUpdateProgram(
          resolvedProjectId,
          request.params["referralProgramId"],
          request.payload,
        ),
      ),
  },
  refundRequests: {
    clearPreference: (request?: {
      params?: { readonly personId?: string; readonly distinctId?: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.refundRequestsClearPreference(resolvedProjectId, {
          personId: request?.params?.["personId"],
          distinctId: request?.params?.["distinctId"],
        }),
      ),
    getPreference: (request?: {
      params?: { readonly personId?: string; readonly distinctId?: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.refundRequestsGetPreference(resolvedProjectId, {
          personId: request?.params?.["personId"],
          distinctId: request?.params?.["distinctId"],
        }),
      ),
    getSettings: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.refundRequestsGetSettings(resolvedProjectId),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly personId?: string;
        readonly distinctId?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.refundRequestsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          personId: request?.params?.["personId"],
          distinctId: request?.params?.["distinctId"],
        }),
      ),
    setPreference: (request: {
      payload: Parameters<VoidhashCoreClient["refundRequestsSetPreference"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.refundRequestsSetPreference(resolvedProjectId, request.payload),
      ),
    updateSettings: (request: {
      payload: Parameters<VoidhashCoreClient["refundRequestsUpdateSettings"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.refundRequestsUpdateSettings(resolvedProjectId, request.payload),
      ),
  },
  reports: {
    createInsight: (request: {
      params: { readonly reportId: string };
      payload: Parameters<VoidhashCoreClient["reportsCreateInsight"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.reportsCreateInsight(resolvedProjectId, request.params["reportId"], request.payload),
      ),
    deleteInsight: (request: {
      params: { readonly reportId: string; readonly insightId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.reportsDeleteInsight(
          resolvedProjectId,
          request.params["reportId"],
          request.params["insightId"],
        ),
      ),
    get: (request: { params: { readonly reportId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.reportsGet(resolvedProjectId, request.params["reportId"]),
      ),
    update: (request: {
      params: { readonly reportId: string };
      payload: Parameters<VoidhashCoreClient["reportsUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.reportsUpdate(resolvedProjectId, request.params["reportId"], request.payload),
      ),
    updateInsight: (request: {
      params: { readonly reportId: string; readonly insightId: string };
      payload: Parameters<VoidhashCoreClient["reportsUpdateInsight"]>[3];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.reportsUpdateInsight(
          resolvedProjectId,
          request.params["reportId"],
          request.params["insightId"],
          request.payload,
        ),
      ),
  },
  sandbox: {
    createAction: (request: {
      payload: Parameters<VoidhashCoreClient["sandboxCreateAction"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.sandboxCreateAction(resolvedProjectId, request.payload),
      ),
    deleteData: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.sandboxDeleteData(resolvedProjectId)),
    getSettings: () =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.sandboxGetSettings(resolvedProjectId),
      ),
    getState: (request: { params: { readonly personId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.sandboxGetState(resolvedProjectId, { personId: request.params["personId"] }),
      ),
    updateSettings: (request: {
      payload: Parameters<VoidhashCoreClient["sandboxUpdateSettings"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.sandboxUpdateSettings(resolvedProjectId, request.payload),
      ),
  },
  schema: {
    get: (request?: { params?: { readonly "if-none-match"?: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.schemaGet(resolvedProjectId, {
          "if-none-match": request?.params?.["if-none-match"],
        }),
      ),
    getEvents: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.schemaGetEvents(resolvedProjectId)),
    getVersion: (request?: { params?: { readonly "if-none-match"?: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.schemaGetVersion(resolvedProjectId, {
          "if-none-match": request?.params?.["if-none-match"],
        }),
      ),
  },
  sdkLinks: {
    claim: (request: {
      params: {
        readonly "x-distinct-id": string;
        readonly "x-distinct-id-encoding"?: "percent";
        readonly "x-identity-token"?: string;
        readonly "x-publishable-key": string;
        readonly "x-client-bundle-id": string;
        readonly "x-client-locale"?: string;
        readonly "x-client-version"?: string;
        readonly "x-is-backgrounded": "true" | "false";
        readonly "x-is-debug-build": "true" | "false";
        readonly "x-nonce"?: string;
        readonly "x-observer-mode": "true" | "false";
        readonly "x-platform": string;
        readonly "x-platform-brand"?: string;
        readonly "x-platform-device"?: string;
        readonly "x-platform-flavor": "native" | "browser";
        readonly "x-platform-flavor-version"?: string;
        readonly "x-platform-version"?: string;
        readonly "x-preferred-locales"?: string;
        readonly "x-sdk": "react-native" | "nitro-ui" | "web" | "ios" | "android";
        readonly "x-sdk-version": string;
        readonly "x-storefront"?: string;
        readonly "x-ad-attribution-consent"?: string;
      };
      payload: Parameters<VoidhashCoreClient["sdkLinksClaim"]>[0]["payload"];
    }) =>
      client.sdkLinksClaim({
        params: {
          "x-distinct-id": request.params["x-distinct-id"],
          "x-distinct-id-encoding": request.params["x-distinct-id-encoding"],
          "x-identity-token": request.params["x-identity-token"],
          "x-publishable-key": request.params["x-publishable-key"],
          "x-client-bundle-id": request.params["x-client-bundle-id"],
          "x-client-locale": request.params["x-client-locale"],
          "x-client-version": request.params["x-client-version"],
          "x-is-backgrounded": request.params["x-is-backgrounded"],
          "x-is-debug-build": request.params["x-is-debug-build"],
          "x-nonce": request.params["x-nonce"],
          "x-observer-mode": request.params["x-observer-mode"],
          "x-platform": request.params["x-platform"],
          "x-platform-brand": request.params["x-platform-brand"],
          "x-platform-device": request.params["x-platform-device"],
          "x-platform-flavor": request.params["x-platform-flavor"],
          "x-platform-flavor-version": request.params["x-platform-flavor-version"],
          "x-platform-version": request.params["x-platform-version"],
          "x-preferred-locales": request.params["x-preferred-locales"],
          "x-sdk": request.params["x-sdk"],
          "x-sdk-version": request.params["x-sdk-version"],
          "x-storefront": request.params["x-storefront"],
          "x-ad-attribution-consent": request.params["x-ad-attribution-consent"],
        },
        payload: request.payload,
      }),
    create: (request: {
      params: {
        readonly "x-distinct-id": string;
        readonly "x-distinct-id-encoding"?: "percent";
        readonly "x-identity-token"?: string;
        readonly "x-publishable-key": string;
        readonly "x-client-bundle-id": string;
        readonly "x-client-locale"?: string;
        readonly "x-client-version"?: string;
        readonly "x-is-backgrounded": "true" | "false";
        readonly "x-is-debug-build": "true" | "false";
        readonly "x-nonce"?: string;
        readonly "x-observer-mode": "true" | "false";
        readonly "x-platform": string;
        readonly "x-platform-brand"?: string;
        readonly "x-platform-device"?: string;
        readonly "x-platform-flavor": "native" | "browser";
        readonly "x-platform-flavor-version"?: string;
        readonly "x-platform-version"?: string;
        readonly "x-preferred-locales"?: string;
        readonly "x-sdk": "react-native" | "nitro-ui" | "web" | "ios" | "android";
        readonly "x-sdk-version": string;
        readonly "x-storefront"?: string;
      };
      payload: Parameters<VoidhashCoreClient["sdkLinksCreate"]>[0]["payload"];
    }) =>
      client.sdkLinksCreate({
        params: {
          "x-distinct-id": request.params["x-distinct-id"],
          "x-distinct-id-encoding": request.params["x-distinct-id-encoding"],
          "x-identity-token": request.params["x-identity-token"],
          "x-publishable-key": request.params["x-publishable-key"],
          "x-client-bundle-id": request.params["x-client-bundle-id"],
          "x-client-locale": request.params["x-client-locale"],
          "x-client-version": request.params["x-client-version"],
          "x-is-backgrounded": request.params["x-is-backgrounded"],
          "x-is-debug-build": request.params["x-is-debug-build"],
          "x-nonce": request.params["x-nonce"],
          "x-observer-mode": request.params["x-observer-mode"],
          "x-platform": request.params["x-platform"],
          "x-platform-brand": request.params["x-platform-brand"],
          "x-platform-device": request.params["x-platform-device"],
          "x-platform-flavor": request.params["x-platform-flavor"],
          "x-platform-flavor-version": request.params["x-platform-flavor-version"],
          "x-platform-version": request.params["x-platform-version"],
          "x-preferred-locales": request.params["x-preferred-locales"],
          "x-sdk": request.params["x-sdk"],
          "x-sdk-version": request.params["x-sdk-version"],
          "x-storefront": request.params["x-storefront"],
        },
        payload: request.payload,
      }),
    open: (request: {
      params: {
        readonly "x-distinct-id": string;
        readonly "x-distinct-id-encoding"?: "percent";
        readonly "x-identity-token"?: string;
        readonly "x-publishable-key": string;
        readonly "x-client-bundle-id": string;
        readonly "x-client-locale"?: string;
        readonly "x-client-version"?: string;
        readonly "x-is-backgrounded": "true" | "false";
        readonly "x-is-debug-build": "true" | "false";
        readonly "x-nonce"?: string;
        readonly "x-observer-mode": "true" | "false";
        readonly "x-platform": string;
        readonly "x-platform-brand"?: string;
        readonly "x-platform-device"?: string;
        readonly "x-platform-flavor": "native" | "browser";
        readonly "x-platform-flavor-version"?: string;
        readonly "x-platform-version"?: string;
        readonly "x-preferred-locales"?: string;
        readonly "x-sdk": "react-native" | "nitro-ui" | "web" | "ios" | "android";
        readonly "x-sdk-version": string;
        readonly "x-storefront"?: string;
        readonly "x-ad-attribution-consent"?: string;
      };
      payload: Parameters<VoidhashCoreClient["sdkLinksOpen"]>[0]["payload"];
    }) =>
      client.sdkLinksOpen({
        params: {
          "x-distinct-id": request.params["x-distinct-id"],
          "x-distinct-id-encoding": request.params["x-distinct-id-encoding"],
          "x-identity-token": request.params["x-identity-token"],
          "x-publishable-key": request.params["x-publishable-key"],
          "x-client-bundle-id": request.params["x-client-bundle-id"],
          "x-client-locale": request.params["x-client-locale"],
          "x-client-version": request.params["x-client-version"],
          "x-is-backgrounded": request.params["x-is-backgrounded"],
          "x-is-debug-build": request.params["x-is-debug-build"],
          "x-nonce": request.params["x-nonce"],
          "x-observer-mode": request.params["x-observer-mode"],
          "x-platform": request.params["x-platform"],
          "x-platform-brand": request.params["x-platform-brand"],
          "x-platform-device": request.params["x-platform-device"],
          "x-platform-flavor": request.params["x-platform-flavor"],
          "x-platform-flavor-version": request.params["x-platform-flavor-version"],
          "x-platform-version": request.params["x-platform-version"],
          "x-preferred-locales": request.params["x-preferred-locales"],
          "x-sdk": request.params["x-sdk"],
          "x-sdk-version": request.params["x-sdk-version"],
          "x-storefront": request.params["x-storefront"],
          "x-ad-attribution-consent": request.params["x-ad-attribution-consent"],
        },
        payload: request.payload,
      }),
    redeem: (request: {
      params: {
        readonly "x-distinct-id": string;
        readonly "x-distinct-id-encoding"?: "percent";
        readonly "x-identity-token"?: string;
        readonly "x-publishable-key": string;
        readonly "x-client-bundle-id": string;
        readonly "x-client-locale"?: string;
        readonly "x-client-version"?: string;
        readonly "x-is-backgrounded": "true" | "false";
        readonly "x-is-debug-build": "true" | "false";
        readonly "x-nonce"?: string;
        readonly "x-observer-mode": "true" | "false";
        readonly "x-platform": string;
        readonly "x-platform-brand"?: string;
        readonly "x-platform-device"?: string;
        readonly "x-platform-flavor": "native" | "browser";
        readonly "x-platform-flavor-version"?: string;
        readonly "x-platform-version"?: string;
        readonly "x-preferred-locales"?: string;
        readonly "x-sdk": "react-native" | "nitro-ui" | "web" | "ios" | "android";
        readonly "x-sdk-version": string;
        readonly "x-storefront"?: string;
      };
      payload: Parameters<VoidhashCoreClient["sdkLinksRedeem"]>[0]["payload"];
    }) =>
      client.sdkLinksRedeem({
        params: {
          "x-distinct-id": request.params["x-distinct-id"],
          "x-distinct-id-encoding": request.params["x-distinct-id-encoding"],
          "x-identity-token": request.params["x-identity-token"],
          "x-publishable-key": request.params["x-publishable-key"],
          "x-client-bundle-id": request.params["x-client-bundle-id"],
          "x-client-locale": request.params["x-client-locale"],
          "x-client-version": request.params["x-client-version"],
          "x-is-backgrounded": request.params["x-is-backgrounded"],
          "x-is-debug-build": request.params["x-is-debug-build"],
          "x-nonce": request.params["x-nonce"],
          "x-observer-mode": request.params["x-observer-mode"],
          "x-platform": request.params["x-platform"],
          "x-platform-brand": request.params["x-platform-brand"],
          "x-platform-device": request.params["x-platform-device"],
          "x-platform-flavor": request.params["x-platform-flavor"],
          "x-platform-flavor-version": request.params["x-platform-flavor-version"],
          "x-platform-version": request.params["x-platform-version"],
          "x-preferred-locales": request.params["x-preferred-locales"],
          "x-sdk": request.params["x-sdk"],
          "x-sdk-version": request.params["x-sdk-version"],
          "x-storefront": request.params["x-storefront"],
        },
        payload: request.payload,
      }),
    resolve: (request: {
      params: {
        readonly "x-distinct-id": string;
        readonly "x-distinct-id-encoding"?: "percent";
        readonly "x-identity-token"?: string;
        readonly "x-publishable-key": string;
        readonly "x-client-bundle-id": string;
        readonly "x-client-locale"?: string;
        readonly "x-client-version"?: string;
        readonly "x-is-backgrounded": "true" | "false";
        readonly "x-is-debug-build": "true" | "false";
        readonly "x-nonce"?: string;
        readonly "x-observer-mode": "true" | "false";
        readonly "x-platform": string;
        readonly "x-platform-brand"?: string;
        readonly "x-platform-device"?: string;
        readonly "x-platform-flavor": "native" | "browser";
        readonly "x-platform-flavor-version"?: string;
        readonly "x-platform-version"?: string;
        readonly "x-preferred-locales"?: string;
        readonly "x-sdk": "react-native" | "nitro-ui" | "web" | "ios" | "android";
        readonly "x-sdk-version": string;
        readonly "x-storefront"?: string;
        readonly "x-ad-attribution-consent"?: string;
      };
      payload: Parameters<VoidhashCoreClient["sdkLinksResolve"]>[0]["payload"];
    }) =>
      client.sdkLinksResolve({
        params: {
          "x-distinct-id": request.params["x-distinct-id"],
          "x-distinct-id-encoding": request.params["x-distinct-id-encoding"],
          "x-identity-token": request.params["x-identity-token"],
          "x-publishable-key": request.params["x-publishable-key"],
          "x-client-bundle-id": request.params["x-client-bundle-id"],
          "x-client-locale": request.params["x-client-locale"],
          "x-client-version": request.params["x-client-version"],
          "x-is-backgrounded": request.params["x-is-backgrounded"],
          "x-is-debug-build": request.params["x-is-debug-build"],
          "x-nonce": request.params["x-nonce"],
          "x-observer-mode": request.params["x-observer-mode"],
          "x-platform": request.params["x-platform"],
          "x-platform-brand": request.params["x-platform-brand"],
          "x-platform-device": request.params["x-platform-device"],
          "x-platform-flavor": request.params["x-platform-flavor"],
          "x-platform-flavor-version": request.params["x-platform-flavor-version"],
          "x-platform-version": request.params["x-platform-version"],
          "x-preferred-locales": request.params["x-preferred-locales"],
          "x-sdk": request.params["x-sdk"],
          "x-sdk-version": request.params["x-sdk-version"],
          "x-storefront": request.params["x-storefront"],
          "x-ad-attribution-consent": request.params["x-ad-attribution-consent"],
        },
        payload: request.payload,
      }),
  },
  session: {
    delete: () => client.sessionDelete(),
    get: () => client.sessionGet(),
  },
  subscriptions: {
    add: (request: { params: { readonly subjectType: string; readonly subjectId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.subscriptionsAdd(
          resolvedProjectId,
          request.params["subjectType"],
          request.params["subjectId"],
        ),
      ),
    list: (request: {
      params: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly subjectType: string;
        readonly subjectId: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.subscriptionsList(resolvedProjectId, {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
          subjectType: request.params["subjectType"],
          subjectId: request.params["subjectId"],
        }),
      ),
    remove: (request: { params: { readonly subjectType: string; readonly subjectId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.subscriptionsRemove(
          resolvedProjectId,
          request.params["subjectType"],
          request.params["subjectId"],
        ),
      ),
  },
  symbols: {
    create: (request: { payload: Parameters<VoidhashCoreClient["symbolsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.symbolsCreate(resolvedProjectId, request.payload),
      ),
    createUploads: (request: {
      payload: Parameters<VoidhashCoreClient["symbolsCreateUploads"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.symbolsCreateUploads(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly symbolFileId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.symbolsDelete(resolvedProjectId, request.params["symbolFileId"]),
      ),
    list: (request?: {
      params?: {
        readonly cursor?: string;
        readonly limit?: number;
        readonly kind?: "javascript" | "apple" | "android";
        readonly appVersion?: string;
      };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.symbolsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
          kind: request?.params?.["kind"],
          appVersion: request?.params?.["appVersion"],
        }),
      ),
  },
  trackingDomains: {
    create: (request: { payload: Parameters<VoidhashCoreClient["trackingDomainsCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.trackingDomainsCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly trackingDomainId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.trackingDomainsDelete(resolvedProjectId, request.params["trackingDomainId"]),
      ),
    get: (request: { params: { readonly trackingDomainId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.trackingDomainsGet(resolvedProjectId, request.params["trackingDomainId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.trackingDomainsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    verify: (request: { params: { readonly trackingDomainId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.trackingDomainsVerify(resolvedProjectId, request.params["trackingDomainId"]),
      ),
  },
  voidql: {
    explain: (request: { payload: Parameters<VoidhashCoreClient["voidqlExplain"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.voidqlExplain(resolvedProjectId, request.payload),
      ),
    getSchema: () =>
      Effect.flatMap(projectId, (resolvedProjectId) => client.voidqlGetSchema(resolvedProjectId)),
    query: (request: { payload: Parameters<VoidhashCoreClient["voidqlQuery"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.voidqlQuery(resolvedProjectId, request.payload),
      ),
  },
  webConversionDestinations: {
    delete: (request: { params: { readonly destinationId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webConversionDestinationsDelete(resolvedProjectId, request.params["destinationId"]),
      ),
    explain: (request: {
      payload: Parameters<VoidhashCoreClient["webConversionDestinationsExplain"]>[1];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webConversionDestinationsExplain(resolvedProjectId, request.payload),
      ),
    getEvent: (request: {
      params: { readonly destinationId: string; readonly transactionId: string };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webConversionDestinationsGetEvent(
          resolvedProjectId,
          request.params["destinationId"],
          request.params["transactionId"],
        ),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webConversionDestinationsList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    upsert: (request: {
      params: { readonly destinationKey: string };
      payload: Parameters<VoidhashCoreClient["webConversionDestinationsUpsert"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webConversionDestinationsUpsert(
          resolvedProjectId,
          request.params["destinationKey"],
          request.payload,
        ),
      ),
  },
  webhooks: {
    create: (request: { payload: Parameters<VoidhashCoreClient["webhooksCreate"]>[1] }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksCreate(resolvedProjectId, request.payload),
      ),
    delete: (request: { params: { readonly webhookId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksDelete(resolvedProjectId, request.params["webhookId"]),
      ),
    get: (request: { params: { readonly webhookId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksGet(resolvedProjectId, request.params["webhookId"]),
      ),
    getDelivery: (request: { params: { readonly deliveryId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksGetDelivery(resolvedProjectId, request.params["deliveryId"]),
      ),
    list: (request?: { params?: { readonly cursor?: string; readonly limit?: number } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksList(resolvedProjectId, {
          cursor: request?.params?.["cursor"],
          limit: request?.params?.["limit"],
        }),
      ),
    listDeliveries: (request: {
      params: { readonly webhookId: string; readonly cursor?: string; readonly limit?: number };
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksListDeliveries(resolvedProjectId, request.params["webhookId"], {
          cursor: request.params["cursor"],
          limit: request.params["limit"],
        }),
      ),
    retryDelivery: (request: { params: { readonly deliveryId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksRetryDelivery(resolvedProjectId, request.params["deliveryId"]),
      ),
    rotate: (request: { params: { readonly webhookId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksRotate(resolvedProjectId, request.params["webhookId"]),
      ),
    test: (request: { params: { readonly webhookId: string } }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksTest(resolvedProjectId, request.params["webhookId"]),
      ),
    update: (request: {
      params: { readonly webhookId: string };
      payload: Parameters<VoidhashCoreClient["webhooksUpdate"]>[2];
    }) =>
      Effect.flatMap(projectId, (resolvedProjectId) =>
        client.webhooksUpdate(resolvedProjectId, request.params["webhookId"], request.payload),
      ),
  },
});

export type GroupedVoidhashNodeEffectClient<ProjectIdError> = ReturnType<
  typeof groupCoreClient<ProjectIdError>
>;
