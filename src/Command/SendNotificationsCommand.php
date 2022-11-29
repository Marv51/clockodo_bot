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
use Symfony\Component\Notifier\ChatterInterface;
use Symfony\Component\Notifier\Recipient\Recipient;
use Symfony\Component\Notifier\Message\ChatMessage;
use Symfony\Component\Notifier\Bridge\MicrosoftTeams\MicrosoftTeamsOptions;
use Symfony\Component\Notifier\Bridge\MicrosoftTeams\Action\OpenUriAction;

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

    private ChatterInterface $notifier;

    private ForgottenEntryService $forgottenService;

    public function __construct(ChatterInterface $notifier, ForgottenEntryService $forgottenService){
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

            $notification = new ChatMessage('Vorsicht: Am '.$entry->format('l, d.m.Y'). ' wurde keine Zeit erfasst.');

            $options = new MicrosoftTeamsOptions();
        
            $options->action((new OpenUriAction())
            ->target("https://my.clockodo.com/de/entries/timetable/?day=" . $entry->format('Y-m-d') . "&view=week")->name("Eintragen"));
            
            $notification->options($options);

            $this->notifier->send($notification); 

        }
        
        //$io->success('You have a new command! Now make it your own! Pass --help to see your options.');

        return Command::SUCCESS;
    }
}
