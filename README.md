<h1 align="center">Alfred Time</h1>

<p align="center">
<img src="https://img.shields.io/badge/Alfred-6.0.5-blue" alt="Alfred Version Compatability">
<img src="https://shields.io/badge/PHP-8.6-blue" alt="PHP Versions Compatibility">
<a href="https://github.com/danstreeter/alfred-time/releases/latest"><img src="https://img.shields.io/github/v/release/danstreeter/alfred-time" alt="GitHub release"></a>
<a href="https://github.com/danstreeter/alfred-time/actions"><img src="https://img.shields.io/github/actions/workflow/status/danstreeter/alfred-time/create_alfred_workflow.yml" alt="build status"></a>
<a href="https://github.com/danstreeter/alfred-time/releases"><img src="https://img.shields.io/github/downloads/danstreeter/alfred-time/total" alt="GitHub downloads"></a>
</p>

<p align="center">
    Basic workflow to start, stop and continue timers for (currently) <a href="https://toggl.com/">Toggl</a>, <a href="https://www.getharvest.com/">Harvest</a>, <a href="https://www.everhour.com/">Everhour</a>, <a href="https://clockify.me/">Clockify</a> or DsTimeTracker (Link coming soon) services through <a href="http://alfredapp.com/">Alfred 6</a>.
</p>

# Dan Streeter's Fork

> Note: I only use/test with DSTimeTracker/Clockify
I do not have a Toggl, Harvest or Everhour, so all my testing has been againt Clockify or DsTimeTracker.

I use this workflow quite a lot so fixed it so it continues to work.

It runs on my Mac running PHP 8.6.0 and Alfred 6.0.5

Main cahnges from archived upstream:

- GitHub Action to build package for easier download
  - Takes the version from the `info.plist` file which will fail by design if a tag already exists.
- New service to consume my own Clockify compatible API.
  - *I may share this once I'm happy with it.*
  - In November 2026 Clockify changed their free tier allowances and added API rate limits. As I use very little of the Clockify service other than time tracking, and tracked time export via the API I did not want to subscribe so I replicated a very simple version of the Clockify API and hosted it as my own service. To keep my 'muscle memory' Alfred based workflow for time tracking, I also added a Service here to use against my own new service.
  - `DS Time Tracker` consumes my own simplified Clockify compatible API and provides the same functioanlity as the Clockify integration.
- Other fork tweaks:
  - Import of
[donners:3107645d](https://github.com/donners/alfred-time/commit/3107645d2d575a25cc87dd908d4ba11e10b36671)
which:
    - Removes the tag step
    - Allows for Starting whilst another running (stops the running task)
    - Shows the elapsed time for a running timer
- The orginal archived upstream Readme below has also been updated to be accurate to this fork.

# Current features

* Set up services through Alfred menus
* Start timer
* Stop timer
* Continue (restart) timer
* All live (no more cache issues)

# How to use

## Features

* Set up your service

![setup](https://github.com/danstreeter/alfred-time/blob/master/resources/screenshots/setup.gif)

* Start a timer

![start](https://github.com/danstreeter/alfred-time/blob/master/resources/screenshots/start.gif)

* Stop a timer

![stop](https://github.com/danstreeter/alfred-time/blob/master/resources/screenshots/stop.gif)

* Continue a timer (using the ⌘ modifier)

![continue](https://github.com/danstreeter/alfred-time/blob/master/resources/screenshots/continue.gif)

# Contribute

* Feel free to let me know if something doesn't work, if you think something could be done better, or just fork and pull request.

# Download

* Workflow is downlodable on the [Release page](https://github.com/danstreeter/alfred-time/releases)

# Alternatives to Alfred Time

* [Alfred Harvest](https://github.com/tinystride/alfred-harvest) by Neil Renicker
* [Alfred Toggl](https://github.com/jason0x43/alfred-toggl) by Jason Cheatha
