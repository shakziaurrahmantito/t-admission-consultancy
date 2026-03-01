<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        "/api/register",
        "/api/login",
        "/api/regCorporate",
        "/api/seeker/createPersonal",
        "/api/seeker/insertEdu",
        "/api/seeker/insertTraining",
        "/api/seeker/insertCertificate",
        "/api/seeker/insertExperience",
        "/api/seeker/insertSkills",
        "/api/seeker/insertCommunication",
        "/api/seeker/createCareer",
        "/api/seeker/createAddress",
        "/api/seeker/seekerProfile",

        "/api/holder/insertJobpost",
        "/api/holder/createCompanyDetails",
        "/api/holder/holderProfile"
    ];
}
