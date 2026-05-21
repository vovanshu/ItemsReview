<?php declare(strict_types=1);

namespace ItemsReview\Job;

use Omeka\Job\AbstractJob;
use Laminas\Mail\Exception\ExceptionInterface as MailException;
use ItemsReview\TraitGeneral;

class DoSignContracts extends AbstractJob
{

    use TraitGeneral;
    
    public function perform(): void
    {

        $process = $this->getArg('process');
        $data = $this->getArg('data');

        // The reference id is the job id for now.
        $referenceIdProcessor = new \Laminas\Log\Processor\ReferenceId();
        $referenceIdProcessor->setReferenceId('items-review/do-sign-contracts/job_' . $this->job->getId());

        $this->getLogger()->addProcessor($referenceIdProcessor);
        try {
            $result = $this->doSignContracts($data);
            $msg = 'Fail';
            if(!empty($result)){
                $msg = '';
                if($data['actionsign'] == 'check'){
                    $msg = $this->translate('Result checking');
                    if(!empty($result['needsign'])){
                        $msg .= "\r\n".$this->translate('Need signing').': '.number_format(count($result['needsign']));
                    }else{
                        $msg .= "\r\n".$this->translate('No Items found that are required to sign the contract');
                    }
                    if(!empty($result['nctpl'])){
                        $msg .= "\r\n".$this->translate('Does not match the template').': '.number_format(count($result['nctpl']));
                    }
                    if(!empty($result['contreconciliation'])){
                        $msg .= "\r\n".$this->translate('Reconciliation no correct').': '.number_format(count($result['contreconciliation']));
                    }
                    if(!empty($result['nocontracts'])){
                        $msg .= "\r\n".$this->translate('Body of contract no correct').': '.number_format(count($result['nocontracts']));
                    }
                    if(!empty($result['propertyofcontsigned'])){
                        $msg .= "\r\n".$this->translate('Signer of contract no correct').': '.number_format(count($result['propertyofcontsigned']));
                    }
                    if(!empty($result['otherpropertyofcont'])){
                        $msg .= "\r\n".$this->translate('Other properties of contract no correct').': '.number_format(count($result['otherpropertyofcont']));
                    }
                }
                if($data['actionsign'] == 'all' || $data['actionsign'] == 'only'){
                    $msg = $this->translate('Result signing');
                    if(!empty($result['signing']['succes'])){
                        $msg .= "\r\n".$this->translate('Succes signed').': '.number_format(count($result['signing']['succes']));
                    }
                    if(!empty($result['signing']['fail'])){
                        $msg .= "\r\n".$this->translate('Signing fail').': '.number_format(count($result['signing']['fail']));
                    }
                    if(!empty($result['signing']['noupdate'])){
                        $msg .= "\r\n".$this->translate('No signing').': '.number_format(count($result['signing']['noupdate']));
                    }
                    if(!empty($result['signing']['metadataerror'])){
                        $msg .= "\r\n".$this->translate('Metadata have error').': '.number_format(count($result['signing']['metadataerror']));
                    }
                }
                if($this->getConf('developing')){
                    ob_start();
                    print_r($result);
                    $msg = ob_get_clean();
                }
                
            }
            $this->getLogger()->info($msg);

        } catch (MailException $e) {
            $this->getLogger()->err((string) $e);
        }

        if ($this->job->getStatus() === \Omeka\Entity\Job::STATUS_ERROR) {
            return;
        }

    }

}
