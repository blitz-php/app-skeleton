<?php

describe('Feature / Example', function (): void {
    it('retourne une réponse HTTP 200 sur la page d\'accueil', function (): void {
        http()
            ->get('/')
            ->assertOk();
    });
});
