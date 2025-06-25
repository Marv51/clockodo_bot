<?php

namespace App\Command;

use App\Service\ForgottenEntryService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsCommand(name: 'app:sendNotifications',
    description: 'This is the main command to send notifications as needed.',)]
class SendNotificationsCommand extends Command
{
    protected function configure() : void
    {
    }

    private MailerInterface  $notifier;

    private ForgottenEntryService $forgottenService;

    public function __construct(MailerInterface $notifier, ForgottenEntryService $forgottenService){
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

        if (count($missing) > 0){
            $message = "";


            foreach ($missing as $entry){  

                //$notification = (new Notification('Clockodo Zeiterfassung'))
                //->content('Vorsicht: Am '.$entry->format('l, d.m.Y'). ' wurde keine Zeit erfasst.')

                //$notification = new ChatMessage('Vorsicht: Am '.$entry->format('l, d.m.Y'). ' wurde keine Zeit erfasst.');

                //$options = new MicrosoftTeamsOptions();
            
                //$options->action((new OpenUriAction())
                //->target("https://my.clockodo.com/de/entries/timetable/?day=" . $entry->format('Y-m-d') . "&view=week")->name("Eintragen"));
                
                //$notification->options($options);

                $message .= 'Hinweis: Am '.$entry->format('l, d.m.Y'). " wurde keine Zeit erfasst.\n";

            }

            $email = (new Email())
                ->from('clockodo@server-fish.de')
                ->to('marvin@server-fish.de')
                //->cc('cc@example.com')
                //->bcc('bcc@example.com')
                //->replyTo('fabien@example.com')
                ->priority(Email::PRIORITY_HIGH)
                ->subject('Es fehlen Zeiteinträge in Clockodo.')
                ->text($message)
                ->html('<p>'.nl2br($message). '.</p>');

            $this->notifier->send($email);

            //$output->write($message);

            //$output->writeln("Sent mail.");

        }
       
        
        return Command::SUCCESS;
    }
}
