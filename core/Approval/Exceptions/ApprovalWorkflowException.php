<?php

namespace Core\Approval\Exceptions;

use Core\Approval\Models\ApprovalRequest;

class ApprovalWorkflowException extends \Exception {

    const ERR001 = 'approval_request_started';
    const ERR002 = 'approval_request_invalid_status';
    const ERR003 = 'approval_request_already_exists';
    const ERR004 = 'approval_action_denied';
    const ERR005 = 'approval_request_not_found';    
    protected $class;
    protected $key;
    protected $message;

    public function __construct(ApprovalRequest $approvalRequest, $errorType = null)
    {
        switch($errorType) {
            case self::ERR001:
                $this->message = 'Approval code: '.$approvalRequest->approval_code.' and Ref ID: '.$approvalRequest->ref_id.' has been started';
                break;
            case self::ERR002:
                $this->message = 'Approval code: '.$approvalRequest->approval_code.' and Ref ID: '.$approvalRequest->ref_id.' invalid status';
                break;
            case self::ERR003:
                $this->message = 'Approval code: '.$approvalRequest->approval_code.' and Ref ID: '.$approvalRequest->ref_id.' already exists';
                break;
            case self::ERR004:
                $this->message = 'Approval code: '.$approvalRequest->approval_code.' and Ref ID: '.$approvalRequest->ref_id.' permission denied';
                break;
            case self::ERR005:
                $this->message = 'Approval code: '.$approvalRequest->approval_code.' and Ref ID: '.$approvalRequest->ref_id.' not found';
                break;            
            default:
                $this->message = 'Approval code: '.$approvalRequest->approval_code.' and Ref ID: '.$approvalRequest->ref_id.' get undefined error';
        }
    }
}