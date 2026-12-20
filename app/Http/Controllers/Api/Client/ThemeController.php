<?php

namespace Pterodactyl\Http\Controllers\Api\Client;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PetroObsidra\Modules\Website\Services\WebsiteContentService;
use RuntimeException;

class ThemeController extends ClientApiController
{
    public function __construct(private WebsiteContentService $content)
    {
        parent::__construct();
    }

    public function index(Request $request): JsonResponse
    {
        $active = $this->content->getThemeForUser($request->user());

        return response()->json([
            'active_theme' => $this->content->toFrontendPayload($active),
            'templates' => $this->content->getCustomerSelectableTemplates(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'template_key' => 'required|string|max:64',
        ]);

        try {
            $theme = $this->content->setThemeForUser($request->user(), $validated['template_key']);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => "Platform theme updated to [{$theme->name}].",
            'active_theme' => $this->content->toFrontendPayload($theme),
        ]);
    }
}
