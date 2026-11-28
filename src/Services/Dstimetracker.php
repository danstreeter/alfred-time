<?php

namespace Godbout\Alfred\Time\Services;

use GuzzleHttp\Client;

/**
 * DSTimeTracker: a self-hosted, Clockify-compatible API.
 *
 * The class name must stay `Dstimetracker` because the workflow derives class and
 * menu namespaces from the service key with ucfirst().
 */
class Dstimetracker extends TimerService
{
    private $client;

    private $user;

    public function __construct($baseUrl, $apiToken)
    {
        $this->client = new Client([
            'base_uri' => rtrim((string) $baseUrl, '/') . '/api/v1/',
            'timeout' => 5,
            'headers' => [
                'content-type' => 'application/json',
                'X-Api-Key' => $apiToken,
            ],
        ]);
    }

    public function projects()
    {
        try {
            $projects = $this->request('GET', "workspaces/{$this->workspaceId()}/projects", [
                'query' => ['archived' => 'false', 'page-size' => 500],
            ]);

            return array_column($projects, 'name', 'id');
        } catch (\Exception $e) {
            return [];
        }
    }

    public function tags()
    {
        try {
            $tags = $this->request('GET', "workspaces/{$this->workspaceId()}/tags", [
                'query' => ['archived' => 'false', 'page-size' => 500],
            ]);

            return array_column($tags, 'name', 'id');
        } catch (\Exception $e) {
            return [];
        }
    }

    public function startTimer()
    {
        try {
            $timer = $this->request('POST', "workspaces/{$this->workspaceId()}/time-entries", [
                'json' => $this->buildPayload(),
            ]);
        } catch (\Exception $e) {
            return false;
        }

        return $timer->id ?? false;
    }

    public function stopCurrentTimer()
    {
        try {
            $timer = $this->request('PATCH', $this->userTimeEntriesUri(), [
                'json' => ['end' => $this->now()],
            ]);
        } catch (\Exception $e) {
            // Includes the 404 returned when no timer is running.
            return false;
        }

        return isset($timer->timeInterval->end);
    }

    public function runningTimer()
    {
        try {
            $timers = $this->request('GET', $this->userTimeEntriesUri(), [
                'query' => ['in-progress' => 'true'],
            ]);

            return isset($timers[0]->id) ? $timers[0] : false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function pastTimers()
    {
        try {
            $timers = $this->request('GET', $this->userTimeEntriesUri(), [
                'query' => [
                    'start' => gmdate('Y-m-d\TH:i:s\Z', strtotime('-30 days')),
                    'page-size' => 50,
                ],
            ]);

            return $this->convertToPastTimers($timers);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function continueTimer($timerId = null)
    {
        /**
         * Timer attributes are stored in env variables
         * gathered in startTimer.
         */
        return $this->startTimer();
    }

    protected function buildPayload()
    {
        $payload = [
            'start' => $this->now(),
            'description' => (string) getenv('timer_description'),
        ];

        // Alfred passes an empty string, not an unset variable, when there is no project or tag.
        if (! empty(getenv('timer_project_id'))) {
            $payload['projectId'] = getenv('timer_project_id');
        }

        if (! empty(getenv('timer_tag_id'))) {
            $payload['tagIds'] = [getenv('timer_tag_id')];
        }

        return $payload;
    }

    protected function convertToPastTimers($timers)
    {
        $projects = $this->projects();
        $tags = $this->tags();

        return array_map(function ($timer) use ($projects, $tags) {
            return $this->buildPastTimerObject($timer, $projects, $tags);
        }, $timers);
    }

    protected function buildPastTimerObject($timer, $projects, $tags)
    {
        $pastTimer = [
            'id' => $timer->id,
            'description' => $timer->description,
        ];

        if (isset($timer->projectId, $projects[$timer->projectId])) {
            $pastTimer['project_id'] = $timer->projectId;
            $pastTimer['project_name'] = $projects[$timer->projectId];
        }

        if (isset($timer->tagIds[0], $tags[$timer->tagIds[0]])) {
            $pastTimer['tag_id'] = $timer->tagIds[0];
            $pastTimer['tags'] = $tags[$timer->tagIds[0]];
        }

        $pastTimer['duration'] = $timer->timeInterval->duration ?? 'running';

        return (object) $pastTimer;
    }

    private function request($method, $uri, $options = [])
    {
        return json_decode($this->client->request($method, $uri, $options)->getBody()->getContents());
    }

    private function user()
    {
        if ($this->user === null) {
            $this->user = $this->request('GET', 'user');
        }

        return $this->user;
    }

    private function workspaceId()
    {
        return $this->user()->activeWorkspace;
    }

    private function userTimeEntriesUri()
    {
        return "workspaces/{$this->workspaceId()}/user/{$this->user()->id}/time-entries";
    }

    private function now()
    {
        return gmdate('Y-m-d\TH:i:s\Z');
    }
}
