<?php

it('presenta l\'API e indica la documentazione', function () {
    $this->getJson('/')
        ->assertOk()
        ->assertExactJson([
            'name' => config('app.name'),
            'docs' => url('/docs/api'),
        ]);
});

it('non indica la documentazione dove non è consultabile', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->getJson('/')
        ->assertOk()
        ->assertJsonPath('docs', null);
});
