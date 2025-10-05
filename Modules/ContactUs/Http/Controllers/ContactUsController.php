<?php

namespace Modules\ContactUs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\ContactUs\Http\Requests\ContactUsRequest;
use Modules\ContactUs\Services\ContactUsService;
class ContactUsController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly ContactUsService $ContactUsServices){}

    public function store(ContactUsRequest $request)
    {
        $this->ContactUsServices->store($request->validated());
        return $this->createdResponse(message: translate_success_message('contact_us', 'created'));
    }
}
