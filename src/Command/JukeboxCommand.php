<?php

declare(strict_types=1);

namespace App\Command;

use App\Jukebox;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class JukeboxCommand extends Command
{
    public function __construct(
        private Jukebox $jukebox
    ) {
        parent::__construct('jukebox:play');
    }

    protected function configure(): void
    {
        $this->setDescription('Run the jukebox application');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $running = true;
        while ($running) {
            $balance = $this->jukebox->getBalance();
            if ($balance > 0) {
                $io->info('Remaining balance: ' . round($balance, 2));
            }
            
            $this->jukebox->listSongs();
            
            $choice = $io->ask('Choose track number (or "q" to quit)', null);
            
            if ($choice === null || strtolower($choice) === 'q') {
                $running = false;
                break;
            }
            
            try {
                $trackNum = (int)$choice;
                $this->jukebox->select($trackNum);
                
                $selected = $this->jukebox->getSelected();
                while ($selected !== null) {
                    $balanceCheck = $this->jukebox->getBalance();
                    $priceCheck = $selected->getPrice();
                    
                    if ($balanceCheck < $priceCheck) {
                        $coinInput = $io->ask('Insert coin (or "q" to quit)', null);
                        
                        if ($coinInput === null || strtolower($coinInput) === 'q') {
                            break;
                        }
                        
                        try {
                            $coinValue = (float)$coinInput;
                            $this->jukebox->insertCoin($coinValue);
                            $selected = $this->jukebox->getSelected();
                        } catch (\Exception $e) {
                            $io->error($e->getMessage());
                        }
                    } else {
                        break;
                    }
                }
                
                $currentSelected = $this->jukebox->getSelected();
                if ($currentSelected === null) {
                    $io->success('Song finished! Select another song or "q" to quit.');
                    $io->newLine();
                }
            } catch (\Exception $e) {
                $io->error($e->getMessage());
            }
        }
        
        return Command::SUCCESS;
    }
}
