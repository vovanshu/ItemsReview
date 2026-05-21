<?php declare(strict_types=1);

namespace ItemsReview\Job;

use Omeka\Job\AbstractJob;
// use Omeka\Stdlib\Mailer as MailerService;
use Laminas\Mail\Exception\ExceptionInterface as MailException;
use ItemsReview\TraitGeneral;

class SendMail extends AbstractJob
{

    use TraitGeneral;
    
    public function perform(): void
    {

        // $config = $services->get('Config');
        // $settings = $services->get('Omeka\Settings');
        // $common = $services->get('ItemsReview\Common');

        $process = $this->getArg('process');
        $receivers = $this->getArg('receivers');
        $subject = $this->getArg('subject');
        $text = $this->getArg('text');

        // The reference id is the job id for now.
        $referenceIdProcessor = new \Laminas\Log\Processor\ReferenceId();
        $referenceIdProcessor->setReferenceId('items-review/sent-mail/job_' . $this->job->getId());

        $logger = $this->serviceLocator->get('Omeka\Logger');
        $logger->addProcessor($referenceIdProcessor);

        $mailer = $this->serviceLocator->get('Omeka\Mailer');

        try {
            $message = $mailer->createMessage();
            $message->addTo($receivers)->setSubject($subject)->setBody($text);
            $mailer->send($message);
        } catch (MailException $e) {
            $logger->err((string) $e);
            // $this->messenger()->addWarning('Unable to send email.'); // @translate
        }

        if ($this->job->getStatus() === \Omeka\Entity\Job::STATUS_ERROR) {
            return;
        }

        /*
        $process = $this->getArg('process');
        $this->logger->notice(
            'E-mail "{subject}" was sent.', // @translate
            [
                'process' => $process,
                'subject' => $subject,
                'text' => $text
            ]
        );
        */
    }


}
