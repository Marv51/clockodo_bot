<?php

namespace App\Command;

use App\Service\ForgottenEntryService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\NotifierInterface;
use Symfony\Component\Notifier\Recipient\Recipient;

class SendNotificationsCommand extends Command
{
    protected static $defaultName = 'app:sendNotifications';
    protected static $defaultDescription = 'This is the main command to send notifications as needed.';

    protected function configure()
    {
        $this
            ->setDescription(self::$defaultDescription)
        ;
    }

    private NotifierInterface $notifier;

    private ForgottenEntryService $forgottenService;

    public function __construct(NotifierInterface $notifier, ForgottenEntryService $forgottenService){
        parent::__construct();
        $this->notifier = $notifier;
        $this->forgottenService = $forgottenService;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        //$io = new SymfonyStyle($input, $output);
        //$arg1 = $input->getArgument('arg1');

        /*if ($arg1) {
            $io->note(sprintf('You passed an argument: %s', $arg1));
        }

        if ($input->getOption('option1')) {
            // ...
        }
        */
        $missing = $this->forgottenService->getMissingTimes();

        foreach ($missing as $entry){  

            //$notification = (new Notification('Clockodo Zeiterfassung'))
            //->content('Vorsicht: Am '.$entry->format('l, d.m.Y'). ' wurde keine Zeit erfasst.')

            $notification = (new Notification('Vorsicht: Am '.$entry->format('l, d.m.Y'). ' wurde keine Zeit erfasst.'))
            ->importance(Notification::IMPORTANCE_HIGH);

            $this->notifier->send($notification); 

        }
        
        //$io->success('You have a new command! Now make it your own! Pass --help to see your options.');

        return Command::SUCCESS;
    }
}
