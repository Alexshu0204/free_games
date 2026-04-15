<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit User'), ['action' => 'edit', $user->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete User'), ['action' => 'delete', $user->id], ['confirm' => __('Are you sure you want to delete # {0}?', $user->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Users'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New User'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="users view content">
            <h3><?= h($user->username) ?></h3>
            <table>
                <tr>
                    <th><?= __('Username') ?></th>
                    <td><?= h($user->username) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($user->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Profile') ?></th>
                    <td><?= $user->hasValue('profile') ? $this->Html->link($user->profile->id, ['controller' => 'Profiles', 'action' => 'view', $user->profile->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($user->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($user->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($user->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Is Active') ?></th>
                    <td><?= $user->is_active ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Action Histories') ?></h4>
                <?php if (!empty($user->action_histories)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Session Id') ?></th>
                            <th><?= __('Action Type') ?></th>
                            <th><?= __('Details Json') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->action_histories as $actionHistory) : ?>
                        <tr>
                            <td><?= h($actionHistory->id) ?></td>
                            <td><?= h($actionHistory->session_id) ?></td>
                            <td><?= h($actionHistory->action_type) ?></td>
                            <td><?= h($actionHistory->details_json) ?></td>
                            <td><?= h($actionHistory->created) ?></td>
                            <td><?= h($actionHistory->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'ActionHistories', 'action' => 'view', $actionHistory->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'ActionHistories', 'action' => 'edit', $actionHistory->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'ActionHistories', 'action' => 'delete', $actionHistory->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $actionHistory->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Labyrinth Players') ?></h4>
                <?php if (!empty($user->labyrinth_players)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Labyrinth Session Id') ?></th>
                            <th><?= __('Position X') ?></th>
                            <th><?= __('Position Y') ?></th>
                            <th><?= __('Action Points') ?></th>
                            <th><?= __('Max Action Points') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->labyrinth_players as $labyrinthPlayer) : ?>
                        <tr>
                            <td><?= h($labyrinthPlayer->id) ?></td>
                            <td><?= h($labyrinthPlayer->labyrinth_session_id) ?></td>
                            <td><?= h($labyrinthPlayer->position_x) ?></td>
                            <td><?= h($labyrinthPlayer->position_y) ?></td>
                            <td><?= h($labyrinthPlayer->action_points) ?></td>
                            <td><?= h($labyrinthPlayer->max_action_points) ?></td>
                            <td><?= h($labyrinthPlayer->created) ?></td>
                            <td><?= h($labyrinthPlayer->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'LabyrinthPlayers', 'action' => 'view', $labyrinthPlayer->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'LabyrinthPlayers', 'action' => 'edit', $labyrinthPlayer->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'LabyrinthPlayers', 'action' => 'delete', $labyrinthPlayer->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $labyrinthPlayer->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Mastermind Sessions') ?></h4>
                <?php if (!empty($user->mastermind_sessions)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Session Id') ?></th>
                            <th><?= __('Secret Code') ?></th>
                            <th><?= __('Max Attempts') ?></th>
                            <th><?= __('Is Completed') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->mastermind_sessions as $mastermindSession) : ?>
                        <tr>
                            <td><?= h($mastermindSession->id) ?></td>
                            <td><?= h($mastermindSession->session_id) ?></td>
                            <td><?= h($mastermindSession->secret_code) ?></td>
                            <td><?= h($mastermindSession->max_attempts) ?></td>
                            <td><?= h($mastermindSession->is_completed) ?></td>
                            <td><?= h($mastermindSession->created) ?></td>
                            <td><?= h($mastermindSession->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'MastermindSessions', 'action' => 'view', $mastermindSession->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'MastermindSessions', 'action' => 'edit', $mastermindSession->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'MastermindSessions', 'action' => 'delete', $mastermindSession->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $mastermindSession->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Session Players') ?></h4>
                <?php if (!empty($user->session_players)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Session Id') ?></th>
                            <th><?= __('Is Winner') ?></th>
                            <th><?= __('Score Value') ?></th>
                            <th><?= __('Moves Count') ?></th>
                            <th><?= __('Action Points Spent') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->session_players as $sessionPlayer) : ?>
                        <tr>
                            <td><?= h($sessionPlayer->id) ?></td>
                            <td><?= h($sessionPlayer->session_id) ?></td>
                            <td><?= h($sessionPlayer->is_winner) ?></td>
                            <td><?= h($sessionPlayer->score_value) ?></td>
                            <td><?= h($sessionPlayer->moves_count) ?></td>
                            <td><?= h($sessionPlayer->action_points_spent) ?></td>
                            <td><?= h($sessionPlayer->created) ?></td>
                            <td><?= h($sessionPlayer->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'SessionPlayers', 'action' => 'view', $sessionPlayer->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'SessionPlayers', 'action' => 'edit', $sessionPlayer->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'SessionPlayers', 'action' => 'delete', $sessionPlayer->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $sessionPlayer->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>