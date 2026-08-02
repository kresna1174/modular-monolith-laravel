<?php

namespace Core\Controllers;

use App\Exceptions\ConflictException;
use App\Exceptions\NotAllowException;
use App\Exceptions\PermissionDeniedException;
use App\Exceptions\PreconditionException;
use Core\Auth;
use finfo;
use Firebase\JWT\ExpiredException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\UnauthorizedException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ApiController extends Controller
{    
    const ENV_DEV = ['local', 'dev', 'dev-bri'];
    protected $user;
    protected $vendor;
    
    public function __construct()
    {
        $this->authticateWithToken();
    }

    protected function authticateWithToken() {
        try {
            $this->user = Auth::user();
        } catch (Throwable $e) {
            return $this->error($e)->throwResponse();
        }
    }    

    public function error($e) {
        $code = Response::HTTP_BAD_REQUEST;
        $version ??= config('params.api.version');

        if ($e instanceof ModelNotFoundException) {            
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'No data found'),
                'version' => $version
            ], Response::HTTP_NOT_FOUND);
        } elseif ($e instanceof NotFoundHttpException) {
            return response([            
                'message' => 'No data found.',
                'version' => $version
            ], Response::HTTP_NOT_FOUND);
        } elseif ($e instanceof ValidationException) {
            return response([            
                'validation' => $e->errors(),
                'version' => $version
            ], $code);
        } elseif ($e instanceof UnauthorizedException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Unauthorized'),
                'version' => $version
            ], Response::HTTP_UNAUTHORIZED);
        } elseif ($e instanceof PermissionDeniedException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Permission Denied'),
                'version' => $version
            ], Response::HTTP_FORBIDDEN);
        } elseif ($e instanceof ConflictException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'The resource already exists'),
                'version' => $version
            ], Response::HTTP_CONFLICT);
        } elseif ($e instanceof PreconditionException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Precondition Required'),
                'version' => $version
            ], Response::HTTP_PRECONDITION_REQUIRED);
        } elseif ($e instanceof NotAllowException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Can\'t retrive the resource'),
                'version' => $version
            ], Response::HTTP_METHOD_NOT_ALLOWED);
        } elseif ($e instanceof ExpiredException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Token Expired'),
                'version' => $version
            ], Response::HTTP_UNAUTHORIZED);
        } elseif ($e instanceof BadRequestException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Service Unavailable'),
                'version' => $version
            ], Response::HTTP_BAD_REQUEST);
        } elseif ($e instanceof \Exception and get_class($e) === \Exception::class) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Service Unavailable'),
                'version' => $version
            ], Response::HTTP_BAD_REQUEST);
        } elseif ($e instanceof BadRequestException) {
            return response([            
                'message' => $this->generateErrorMessage($e->getMessage(), $e, 'Bad Request'),
                'version' => $version
            ], Response::HTTP_BAD_REQUEST);
        } else {
            $message = $e->getMessage();
            $data = json_decode($message, true);
            
            if (is_array($data)) {
                $response = [];
                
                if (!empty($data['message'])) {
                    $response['message'] = $this->generateErrorMessage($data['message'], $e);                    
                    unset($data['message']);
                }

                if (!empty($data['data'])) {
                    $response['data'] = $data['data'];                    
                } else {
                    $response['data'] = $data;
                }
                
                return response($response, $code);
            } else {
                $safeMessage = mb_convert_encoding($e->getMessage(), 'UTF-8', 'UTF-8');
                $log = get_class($e).' => '.$safeMessage . ' - ' . $e->getFile() . '::' . $e->getLine();
                $log .= "\nURL:".request()->method().':'.request()->url();
                if (request()->all()) {
                    $log .= "\nRequest Params:".json_encode(request()->all(), JSON_INVALID_UTF8_SUBSTITUTE);
                }
                if (Auth::user()) {
                    $log .= "\nUser:".json_encode(Auth::user(), JSON_INVALID_UTF8_SUBSTITUTE);
                }
                $log .= "\nTrace:\n".$e->getTraceAsString();

                Log::critical($log);

                $message = in_array(env('APP_ENV'), self::ENV_DEV) ? $safeMessage : 'Service Unavailable';
                return response([
                    'message' => $this->generateErrorMessage($message, $e),
                    'version' => $version
                ], $code);
            }
        }
    }

    protected function generateErrorMessage($message, $e, $default = '')
    {   
        $message = $message ? $message : $default;
        if (in_array(env('APP_ENV'), self::ENV_DEV)) {
            $message .= ' - '.$e->getFile().'::'.$e->getLine();
        }
        return $message;
    }

    public function response($message, $data = null, $code = null) {
        $code ??= Response::HTTP_OK;
        $response = $this->buildReponse($message, $data);
        return response($response, $code);
    }

    protected function buildReponse($message, $data = null, $version = null) {        
        $version ??= config('params.api.version');
        $response = [];    
        
        if (is_array($message) || is_object($message)) {
            $response['data'] = $message;
        } else {
            $response['message'] = $message;
        }
        
        if (!empty($data)) {
            $response['data'] = $data;
        } else {
            if (is_array($message)) {
                $response['data'] = $message;
            }
        }

        $response['version'] = $version;

        return $response;
    }

    public function file($path, $fileName = null) {   
        try {
            $content = file_get_contents($path);
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->buffer($content);

            if (strpos($mimeType, 'image') !== FALSE) {
                return $this->fileImage($content, $mimeType, $fileName);
            } elseif (strpos($mimeType, 'pdf') !== FALSE) {
                return $this->filePdf($content, $fileName);
            } else {
                return $this->download($path, $fileName);
            }
        } catch(Throwable $e) {
            if (in_array(env('APP_ENV'), self::ENV_DEV)) {
                throw $e;              
            } else {
                throw new NotFoundHttpException();
            }
        }
    }

    protected function fileImage($content, $mimeType, $fileName = null) {
        $response = response($content)
            ->header('content-type', $mimeType);
        
        if ($fileName) {
            $response->header('Content-disposition','inline; filename="'.$fileName.'"');
        }

        return $response;
    }

    protected function filePdf($content, $fileName = null) {
        $response = response($content)->header('content-type', 'application/pdf');
        if ($fileName) {
            $response->header('Content-disposition','inline; filename="'.$fileName.'"');
        }

        return $response;
    }

    protected function download($path, $fileName = null) {
        if ($path instanceof \Psr\Http\Message\UriInterface || filter_var((string) $path, FILTER_VALIDATE_URL)) {
            return redirect((string) $path);
        }
        return response()->download($path, $fileName);
    }
}