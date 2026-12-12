<?php

namespace DeanHowe\Laravel\Moof\Console\Commands;

use DeanHowe\Laravel\Moof\Data\GitHubberData;
use DeanHowe\Laravel\Moof\MultiDomain\Console\DomainCommandTrait;
use Illuminate\Console\Command;
use Illuminate\Console\GeneratorCommand;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use function Laravel\Prompts\text;
use Symfony\Component\Yaml\Yaml;

/**
 * MoofMoofDeveloperCommand.
 *
 * It's really a GitHub command.
 *
 * Takes a github `username` or `username/rpo-name` and download github info for the user and clones four branches if they are there.
 *      - https://github.com/<username>/<username>
 *      - https://github.com/<username>/<username>.github.io
 *      - https://github.com/<username>/<username>-private
 *      - https://github.com/<username>/<username>-moof
 */
class MoofMoofDeveloperCommand extends GeneratorCommand implements PromptsForMissingInput
{
    use DomainCommandTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'x-moof:developer
                           {github_username : the github username to create accounts for}}';

    protected $description = 'Setup the developer environment for Moof Moof';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {

        $username = $this->argument('github_username');

        $gitHubRawDetails = Cache::rememberForever('github.users.' . $username, function () use ($username) {
            return Http::get('https://api.github.com/users/' . $username)->json();
        });

        $gitHubRawDetails = collect($gitHubRawDetails);

        if ($gitHubRawDetails->has('status') && $gitHubRawDetails->doesntContain('node_id') && $gitHubRawDetails['status'] === '404') {

            $this->error("{$username} does not appear to a valid GitHUb user.");
            $this->newLine();

            return;
        }

        $gitHubDetails = GitHubberData::from($gitHubRawDetails);

        $yaml = Yaml::dump($gitHubDetails->toArray(), 2, 4, Yaml::DUMP_MULTI_LINE_LITERAL_BLOCK);

        ray($gitHubRawDetails)->orange();
        ray($yaml)->orange();

        $repos = $this->downloadGithubRepo($username);
    }

    protected function promptForMissingArgumentsUsing(): array
    {

        return [
            'github_username' => fn () => text(
                label: 'Which GitHub username should be used?',
                required: true,
            ),
        ];
    }

    protected function getStub()
    {
        // TODO: Implement getStub() method.
    }
}
